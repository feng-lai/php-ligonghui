<?php

namespace app\api\logic\cms;

use app\api\model\Admin;
use app\api\model\AdminLog;
use app\api\model\AdminToken;
use app\api\model\AdminRole;
use app\api\model\College;
use think\Exception;
use think\Db;
use app\common\tools\Sync;

/**
 * 后台用户-逻辑
 * User: Yacon
 * Date: 2022-08-11
 * Time: 21:24
 */
class AdminLogic
{
    static public function cmsList($request)
    {
        $map['a.is_deleted'] = ['=', 1];
        if ($request['keyword']) $map['a.name|a.number'] = ['like', '%' . $request['keyword'] . '%'];
        if ($request['disabled']) $map['a.disabled'] = ['=', $request['disabled']];
        if ($request['college_uuid']) $map['a.college_uuid'] = ['=', $request['college_uuid']];
        $result = Admin::build()
            ->field(
                'a.uuid,
                a.name,
                a.mobile,
                r.name as role_name,
                a.number,
                a.college_uuid,
                c.name as college_name,
                a.img,
                (select count(1) as num from course where admin_uuid = a.uuid and is_deleted = 1) as course,
                ROUND((select AVG(point) as num from evaluate where admin_uuid = a.uuid and is_deleted = 1),1) as evaluate,
                a.level,
                a.gender,
                a.last_login,
                a.disabled,
                (select count(1) as num from admin where name = a.name and is_deleted = 1) as same_name_num'

            )
            ->alias('a')
            ->join('admin_role r', 'r.uuid = a.role_uuid', 'left')
            ->join('college c', 'c.uuid = a.college_uuid', 'left')
            ->where($map)
            ->order('a.uuid desc')
            ->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);

        return $result;
    }

    static public function cmsDetail($id)
    {
        return Admin::build()
            ->alias('a')
            ->join('college c','c.uuid = a.college_uuid')
            ->where('a.uuid', $id)
            ->where('a.is_deleted', '=', 1)
            ->field('
                a.uuid,
                a.name,
                a.number,
                a.img,
                a.gender,
                c.name as college_name,
                (select count(1) as num from course where admin_uuid = a.uuid and is_deleted = 1) as course,
                (select count(1) as num from course where admin_uuid = a.uuid and is_deleted = 1 and status = 4) as course_cancel,
                (select count(1) as num from course where admin_uuid = a.uuid and is_deleted = 1 and status = 3) as course_done,
                ROUND((select AVG(point) as num from evaluate where admin_uuid = a.uuid and is_deleted = 1),1) as evaluate
            '
            )
            ->find();
    }

    static public function cmsAdd($request)
    {
        try {
            Db::startTrans();
            AdminRole::build()->findOrFail($request['role_uuid']);
            if (Admin::build()->where('mobile', $request['mobile'])->count()) {
                throw new Exception('账号已存在', 500);
            }
            $data = [
                'uuid' => uuid(),
                'name' => $request['name'],
                'password' => md6($request['password']),
                'email' => $request['email'],
                'mobile' => $request['mobile'],
                'role_uuid' => $request['role_uuid'],
                'create_time' => now_time(time()),
                'update_time' => now_time(time()),
            ];
            Admin::build()->save($data);
            //添加token
            $token = AdminToken::build();
            $token->uuid = uuid();
            $token->admin_uuid = $data['uuid'];
            $token->create_time = now_time(time());
            $token->update_time = now_time(time());
            $token->save();
            Db::commit();
            return $data['uuid'];
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsEdit($request,$userInfo)
    {
        try {
            if(!$request['disabled']){
                return ['msg'=>'disabled不能为空'];
            }
            $text = '拉黑';
            if($request['disabled'] == 1){
                $text = '解除拉黑';
            }
            $user = Admin::build()->where('uuid', $request['uuid'])->find();
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '教师管理', $text.':'.$user->name, $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsDelete($id)
    {
        try {
            Admin::build()->where('uuid', $id)->update(['is_deleted' => 2]);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function setPermission($request,$userInfo){
        try {
            AdminRole::build()->where('uuid',$request['role_uuid'])->findOrFail();
            College::build()->where('uuid',$request['college_uuid'])->findOrFail();
            foreach(explode(',',$request['uuid']) as $v){
                Admin::build()->where('uuid',$v)->update([
                    'level'=>$request['level'],
                    'role_uuid'=>$request['role_uuid'],
                    'college_uuid'=>$request['college_uuid']
                ]);
            }
            AdminLog::build()->add($userInfo['uuid'], '教师管理', '权限设置', $request);
            return true;
        }catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }
    static public function sync($userInfo){
        try {
            Sync::build()->getData(2);
            AdminLog::build()->add($userInfo['uuid'], '教师管理', 'CAS同步');
            return true;
        }catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }
}
