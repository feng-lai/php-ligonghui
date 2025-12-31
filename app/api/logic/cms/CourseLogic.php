<?php

namespace app\api\logic\cms;

use app\api\model\Admin;
use app\api\model\AdminLog;
use app\api\model\Cate;
use app\api\model\Course;
use app\api\model\College;
use app\api\model\Order;
use think\Exception;
use think\Db;

/**
 *课程逻辑
 */
class CourseLogic
{
    static public function cmsList($request, $userInfo)
    {
        $where = ['c.is_deleted' => 1];
        if ($request['name']) {
            $where['c.name'] = ['like', '%' . $request['name'] . '%'];
        }
        if ($request['admin_uuid']) {
            $where['c.admin_uuid'] = ['=', $request['admin_uuid']];
        }
        if ($request['begin']) {
            $where['c.begin'] = ['=', $request['begin']];
        }
        if ($request['status']) {
            $where['c.status'] = ['=', $request['status']];
        }
        if ($request['cate_uuid']) {
            $where['c.cate_uuid'] = ['=', $request['cate_uuid']];
        }
        if ($request['vis']) {
            $where['c.vis'] = ['=', $request['vis']];
        }
        if ($request['start_time'] && $request['end_time']) {
            $where['c.create_time'] = ['BETWEEN',[$request['start_time'], $request['end_time']]];
        }else if($request['start_time']){
            $where['c.create_time'] = ['>=',$request['start_time']];
        }else if($request['end_time']){
            $where['c.create_time'] = ['<=',$request['end_time']];
        }
        if ($request['admin_name']) {
            $where['a.name'] = ['like', '%' . $request['admin_name'] . '%'];
        }

        $result = Course::build()
            ->alias('c')
            ->field('
                c.uuid,
                c.name,
                a.name as admin_name,
                a.uuid as admin_uuid,
                a.number as admin_number,
                ca.name as cate_name,
                (select count(1) as num from `order` where (course_uuid = c.uuid and is_deleted = 1  and order.status = 1) or (course_uuid = c.uuid and is_deleted = 1  and order.status = 2 and order.cancel_type != 1)) as order_num,
                (select count(1) as num from `sign` where course_uuid = c.uuid and is_deleted = 1) as sign_num,
                (select avg(point) as num from `evaluate` where course_uuid = c.uuid and is_deleted = 1) as score,
                c.status,
                c.create_time,
                c.class_begin,
                c.college,
                c.begin,
                c.vis
            ')
            ->join('admin a', 'a.uuid = c.admin_uuid', 'left')
            ->join('cate ca', 'ca.uuid = c.cate_uuid', 'left');
        $result = $result->where($where);

        if ($request['college_uuid']) {
            $result = $result->where("FIND_IN_SET('{$request['college_uuid']}', c.college)");
        }

        $result = $result->order('c.create_time desc')->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);

        foreach ($result as $v) {
            $college = $v->college;
            if ($college) {
                $res = [];
                foreach (explode(',', $college) as $val) {
                    $res[] = College::build()->where('is_deleted', 1)->where('uuid', $val)->value('name');
                }
                $v->college = implode(',', $res);
            }
        }
        AdminLog::build()->add($userInfo['uuid'], '拼课课程', '查询列表', $request);
        return $result;
    }

    static public function cmsDetail($id, $userInfo)
    {
        $data = Course::build()->where('uuid', $id)->where('is_deleted', 1)->findOrFail();
        $data->cate_name = Cate::build()->where('uuid', $data->cate_uuid)->value('name');
        if ($data->college) {
            $data->college_name = College::build()->whereIn('uuid', explode(',', $data->college))->column('name');
        }else{
            $data->college_name = [];
        }
        $data->admin_name = Admin::build()->where('uuid', $data->admin_uuid)->value('name');
        $data->order_num = Order::build()->where(['course_uuid'=> $data->uuid,'status'=>1])->whereOr(function($query) use ($data){
            $query->where(['course_uuid'=> ['=',$data->uuid],'status'=>['=',2],'cancel_type'=>['<>',1]]);
        })->count();
        AdminLog::build()->add($userInfo['uuid'], '拼课课程', '查询详情:' . $data->name, $id);
        return $data;
    }

    static public function cmsAdd($request, $userInfo)
    {
        try {
            $request['create_time'] = now_time(time());
            $request['update_time'] = now_time(time());
            $request['uuid'] = uuid();
            if($request['class_begin'] < $request['end']){
                return ['msg'=>'上课时间不能早于报名结束时间'];
            }
            Course::build()->insert($request);
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', '新增：' . $request['name'], $request);
            return $request['uuid'];
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsEdit($request, $userInfo, $uuid)
    {
        try {
            $user = Course::build()->where('uuid', $uuid)->findOrFail();
            if($user->status == 1|| $user->status == 2){
                $users = Order::build()->where('course_uuid',$uuid)->where('status',1)->where('is_deleted',1)->select();
                if($request['address'] != $user->address){
                    if(count($users)){
                        foreach ($users as $v){
                            //更新地点
                            send_msg($v->user_uuid, $v->uuid, '', '您即将进行的' . $user->name . '上课地点发生变更，请及时查看',$uuid);
                        }
                    }
                }
                if(($request['class_begin'] != $user->class_begin) || ($request['class_end'] != $user->class_end)){
                    if(count($users)){
                        foreach ($users as $v){
                            //更新上课时间
                            send_msg($v->user_uuid, $v->uuid, '', '您即将进行的' . $user->name . '上课时间发生变更，请及时查看',$uuid);
                        }
                    }
                }
            }
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', '更新：' . $request['name'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsDelete($id, $userInfo)
    {
        try {
            if (!Course::build()->whereIn('uuid', explode(',', $id))->where('is_deleted', 1)->where('status', 3)->count()) {
                return ['msg' => '已完成的课程才能删除'];
            }
            Course::build()->whereIn('uuid', explode(',', $id))->update(['is_deleted' => 2]);
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', '删除：' . $id, $id);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function setVis($request, $userInfo, $uuid)
    {
        try {
            $user = Course::build()->where('uuid', $uuid)->findOrFail();
            $text = '上架';
            if ($request['vis'] == 2) {
                $text = '下架';
                //if ($user->status != 1) {
                    //return ['msg' => '拼课中的课程才能下架'];
                //}
            }
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', $text . ':' . $user['name'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function cancel($request, $userInfo, $uuid)
    {
        try {
            DB::startTrans();
            $user = Course::build()->where('uuid', $uuid)->where('is_deleted', 1)->findOrFail();
            if (!in_array($user->status, [1, 2])) {
                return ['msg' => '已完成或者已取消的课程不能取消'];
            }
            //已报名用户修改为取消
            $order = Order::build()->where('course_uuid', $uuid)->where('is_deleted', 1)->select();
            Order::build()->where('course_uuid', $uuid)->where('is_deleted', 1)->update(['status' => 2, 'cancel_type' => 3, 'reason' => $request['reason'],'cancel_time' => date('Y-m-d H:i:s')]);
            $user->save(['status' => 4, 'reason' => $request['reason'], 'cancel_type' => 3, 'cancel_time' => date('Y-m-d H:i:s')]);
            //发送取消通知
            foreach ($order as $v) {
                send_msg($v->user_uuid, $v->uuid, '', '你报名的' . $user->name . '因'.$request['reason'].'，报名已取消，可到报名详情查看原因',$uuid);
            }
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', '取消课程：' . $user->name, $uuid);
            Db::commit();
            return true;
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function setMinMax($request, $userInfo, $uuid)
    {
        $course = Course::build()->where('uuid', $uuid)->findOrFail();
        if ($course->status != 1) {
            return ['msg' => '报名中的课程才能修改'];
        }
        if ($request['min'] > $request['max']) {
            return ['msg' => '最少成团数不能大于最大成团数'];
        }
        if ($request['min'] > $course->min) {
            return ['msg' => '最少成团数只能减少'];
        }
        if ($request['max'] < $course->max) {
            return ['msg' => '最大成团数只能增加'];
        }
        //当前报名人数
        $num = Order::build()->where('status', 1)->where('is_deleted', 1)->where('course_uuid', $uuid)->count();
        if ($num > $request['min']) {
            return ['msg' => '最少成团数不能比已报名的人数少'];
        }
        $course->save(['min' => $request['min'], 'max' => $request['max']]);
        AdminLog::build()->add($userInfo['uuid'], '拼课课程', '修改最少最大成团人数：' . $course->name, $request);
        return true;
    }

    static function setMax($request, $userInfo, $uuid)
    {
        try {
            DB::startTrans();
            $course = Course::build()->where('uuid', $uuid)->findOrFail();
            if ($course->status != 2) {
                return ['msg' => '待开课的课程才能追加'];
            }
            if ($request['max'] < $course->max) {
                return ['msg' => '最大成团数只能增加'];
            }
            //修改为拼课中状态，结束时间修改为当前时间+1天
            $course->save(['max' => $request['max'], 'status' => 1, 'end' => now_time(time() + 3600 * 24)]);
            AdminLog::build()->add($userInfo['uuid'], '拼课课程', '追加最大成团人数：' . $course->name, $request);
            Db::commit();
            return true;
        } catch (Exception $e) {
            Db::rollback();
            throw new Exception($e->getMessage(), 500);
        }
    }
}
