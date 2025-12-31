<?php

namespace app\api\logic\mini;

use app\api\model\Order;
use app\api\model\User;
use app\api\model\Message;

/**
 * 用户信息-逻辑
 */
class UserLogic
{
    static public function miniList($userInfo)
    {
        // 用户信息
        $result = User::build()
            ->field('
                    uuid,
                    name,
                    college_uuid,
                    (select name from `college` where is_deleted = 1 and uuid = user.college_uuid) as college_name,
                    (select img from `college` where is_deleted = 1 and uuid = user.college_uuid) as college_img,
                    avatar,
                    mobile,
                    number,
                    major,
                    enrol_time,
                    (select count(1) as num from `order` where status = 1 and is_deleted = 1 and user_uuid = "' . $userInfo['uuid'] . '") as order_num,
                    (select count(1) as num from `sign` where is_deleted = 1 and user_uuid = "' . $userInfo['uuid'] . '") as sign_num,
                    (select count(1) as num from `order` where status = 2 and is_deleted = 1 and user_uuid = "' . $userInfo['uuid'] . '") as order_cancel_num,
                    (select count(1) as num from `collect` where is_deleted = 1 and user_uuid = "' . $userInfo['uuid'] . '") as collect_num,
                    (select count(1) as num from `message` where `read` = 0 and is_deleted = 1 and user_uuid = "' . $userInfo['uuid'] . '") as read_num
              ')
            ->where('uuid', $userInfo['uuid'])
            ->find();
        //拼团中
        $result->my_course_stat = [
            Order::build()->alias('o')->join('course c','c.uuid = o.course_uuid')->where(['o.user_uuid'=>$userInfo['uuid'],'o.is_deleted'=>1,'c.status'=>1,'o.status'=>1])->count(),
            Order::build()->alias('o')->join('course c','c.uuid = o.course_uuid')->where(['o.user_uuid'=>$userInfo['uuid'],'o.is_deleted'=>1,'c.status'=>2,'o.status'=>1])->count(),
            Order::build()->alias('o')->join('course c','c.uuid = o.course_uuid')->where(['o.user_uuid'=>$userInfo['uuid'],'o.is_deleted'=>1,'c.status'=>3,'o.status'=>1])->count(),
            Order::build()->where(['user_uuid'=>$userInfo['uuid'],'is_deleted'=>1,'status'=>2])->count(),
        ];
        return $result;
    }
}
