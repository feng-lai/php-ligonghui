<?php

namespace app\api\logic\cms;

use app\api\model\AdminLog;
use app\api\model\Order;
use app\api\model\User;
use app\api\model\Score;
use app\api\model\UserInterrest;
use app\api\model\UserRelation;
use app\common\tools\Sync;
use think\Exception;
use think\Db;

/**
 * 用户管理-用户列表-逻辑
 * User: Yacon
 * Date: 2022-08-11
 * Time: 21:24
 */
class UserLogic
{
    static public function cmsList($request, $userInfo)
    {
        $map['a.is_deleted'] = 1;
        $request['name'] ? $map['a.name'] = ['like', '%' . $request['name'] . '%'] : '';
        $request['disabled'] ? $map['a.disabled'] = ['=', $request['disabled']] : '';
        $request['grade'] ? $map['a.grade'] = ['=', $request['grade']] : '';
        $request['college_uuid'] ? $map['a.college_uuid'] = ['=', $request['college_uuid']] : '';
        $request['class'] ? $map['a.class'] = ['=', $request['class']] : '';
        $request['number'] ? $map['a.number'] = ['=', $request['number']] : '';
        if ($request['sign_max'] && $request['sign_min']) {
            if ($request['sign_max'] - $request['sign_min'] < 0) {
                return ['未签到次数最大值不能少于未签到次数最少值'];
            }
        }
        $result = User::build()
            ->field('a.uuid,
            a.name,
            a.avatar,
            a.number,
            a.class,
            c.name as college_name,
            a.grade,
            a.major,
            a.mobile,
            a.disabled,
            (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1) as sign_num,
            ((select count(1) as num from `order` where user_uuid = a.uuid and is_deleted = 1 and status = 1) - (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1)) as no_sign')
            ->alias('a')
            ->join('college c', 'c.uuid = a.college_uuid')
            ->where($map);
        if ($request['sign_min']) {
            $result = $result->where('((select count(1) as num from `order` where user_uuid = a.uuid and is_deleted = 1 and status = 1) - (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1))>=' . $request['sign_min']);
        }
        if ($request['sign_max']) {
            $result = $result->where('((select count(1) as num from `order` where user_uuid = a.uuid and is_deleted = 1 and status = 1) - (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1))<=' . $request['sign_max']);
        }
        $result = $result->order('a.create_time desc')
            ->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);
        foreach($result as &$item) {
            $item->order_finish_num = Order::build()->alias('o')->join('course c','c.uuid = o.course_uuid')->where('o.user_uuid', $item['uuid'])->where('o.status',1)->where('c.status','in',[2,3])->count();
            $item->order_num = Order::build()->alias('o')->join('course c','c.uuid = o.course_uuid')->where('o.user_uuid', $item['uuid'])->where('c.status',1)->where('o.status',1)->count();
        }
        AdminLog::build()->add($userInfo['uuid'], '学生管理', '查询列表');
        return $result;
    }

    static public function cmsDetail($id, $userInfo)
    {
        $result = User::build()
            ->alias('a')
            ->where('a.uuid', $id)
            ->where('a.is_deleted', 1)
            ->join('college c', 'c.uuid = a.college_uuid')
            ->field('
                    a.uuid,
                    a.name,
                    a.avatar,
                    a.mobile,
                    c.name as college_name,
                    a.grade,
                    a.major,
                    a.number,
                    a.gender,
                    (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1) as sign_num,
                    ((select count(1) as num from `order` where user_uuid = a.uuid and is_deleted = 1 and status = 1) - (select count(1) as num from sign where user_uuid = a.uuid and is_deleted = 1)) as no_sign,
                    (select count(1) as num from `order` where user_uuid = a.uuid and is_deleted = 1 and status = 1) as order_num,
                    (select count(1) as num from `order` left join `course` on `course`.uuid = `order`.course_uuid where `order`.user_uuid = a.uuid and `order`.is_deleted = 1 and `order`.status = 1 and `course`.status = 3) as course_num
            ')
            ->find();
        AdminLog::build()->add($userInfo['uuid'], '学生管理', '查询详情：' . $result->name);

        return $result;
    }

    // static public function cmsAdd($request,$userInfo){
    //   try {
    //       Db::startTrans();
    //     $data = [
    //       'uuid' => uuid(),
    //       'create_time' => now_time(time()),
    //       'update_time' => now_time(time()),
    //     ];
    //     User::build()->insert($data);
    //     Db::commit();
    //     return $data['uuid'];
    //   } catch (Exception $e) {
    //       Db::rollback();
    //       throw new Exception($e->getMessage(), 500);
    //   }
    // }

    static public function cmsEdit($request, $userInfo)
    {
        try {
            Db::startTrans();
            if(!$request['disabled']){
                return ['msg'=>'disabled不能为空'];
            }
            $text = '拉黑';
            if($request['disabled'] == 1){
                $text = '解除拉黑';
            }
            $user = User::build()->where('uuid', $request['uuid'])->find();
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '学生管理', $text.':'.$user->name, $request);
            Db::commit();
            return true;
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage(), 500);
        }
    }
    static public function sync($userInfo){
        try {
            Sync::build()->getData(1);
            AdminLog::build()->add($userInfo['uuid'], '学生管理', 'CAS同步');
            return true;
        }catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    // static public function cmsDelete($id,$userInfo){
    //   try {
    //     Db::startTrans();
    //     User::build()->where('uuid',$id)->update(['is_deleted'=>2]);
    //     Db::commit();
    //     return true;
    //   } catch (Exception $e) {
    //       Db::rollback();
    //       throw new Exception($e->getMessage(), 500);
    //   }
    // }
}
