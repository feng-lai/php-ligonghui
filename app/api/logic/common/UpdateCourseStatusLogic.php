<?php

/**
 * Author Yacon
 * Date 2022/02/15 16:45
 */

namespace app\api\logic\common;

use app\api\model\Course;

use app\api\model\Feedback;
use app\api\model\Feel;
use app\api\model\Message;
use app\api\model\Order;
use app\api\model\User;

class UpdateCourseStatusLogic
{

    public static function sync()
    {
        //更新报名结束的拼课中的课程
        $course = Course::build()
            ->field('
                (select count(1) as num from `order` where status = 1 and is_deleted = 1 and course_uuid = course.uuid) as num,
                uuid,
                min,
                name
            ')
            ->where('is_deleted',1)
            ->where('status',1)
            ->where('end','<',now_time(time()))
            ->select();
        foreach($course as $v){
            $user = Order::build()->where('course_uuid',$v->uuid)->where('status',1)->select();
            if($v->num < $v->min){
                //不够人数，取消
                Order::build()->where('course_uuid',$v->uuid)->where('status',1)->update(['reason'=>'不满足成班条件','cancel_type'=>2,'status'=>2,'cancel_time'=>date('Y-m-d H:i:s')]);
                Course::build()->where('uuid',$v->uuid)->update(['reason'=>'不满足成班条件','cancel_type'=>2,'status'=>4,'cancel_time'=>date('Y-m-d H:i:s')]);
                $text = '你报名的'.$v->name.'，未达到开课人数，拼课已取消';
                //通知
                foreach ($user as $val){
                    send_msg($val->user_uuid,$val->uuid,'',$text,$v->uuid);
                }
            }else{
                //满足成班条件更新为待开课
                Course::build()->where('uuid',$v->uuid)->update(['status'=>2]);
            }
        }

        //待开课前一天通知
        $course = Course::build()
            ->field('
                (select count(1) as num from `order` where status = 1 and is_deleted = 1 and course_uuid = course.uuid) as num,
                uuid,
                min,
                name,
                class_begin
            ')
            ->where('is_deleted',1)
            ->where('status','=',2)
            ->whereBetween('class_begin',[date('Y-m-d', strtotime('+1 day')),date('Y-m-d', strtotime('+1 day')).' 23:59:59'])
            ->select();
        foreach($course as $v){
            $user = Order::build()->where('course_uuid',$v->uuid)->where('status',1)->select();
            $text = '你报名的活动将于明天'.$v->class_begin.'开始，请按时到场签到';
            //通知
            foreach ($user as $val){
                if(!Message::build()->where(['order_uuid'=>$val->uuid,'content'=>$text,'user_uuid'=>$val->user_uuid,'course_uuid'=>$v->uuid])->count()){
                    send_msg($val->user_uuid,$val->uuid,'',$text,$v->uuid);
                }

            }
        }

        //更新待开课为已完成
        $course = Course::build()
            ->where('is_deleted',1)
            ->where('status',2)
            ->where('class_end','<',now_time(time()))
            ->select();
        foreach($course as $v){
            Course::build()->where('uuid',$v->uuid)->update(['status'=>3]);
            //通知
            $order = Order::build()->where('course_uuid',$v->uuid)->where('status',1)->select();
            foreach ($order as $val){
                if(!Feel::build()->where(['order_uuid'=>$val->uuid,'user_uuid'=>$val->user_uuid])->where('status','<>',2)->count()){
                    send_msg($val->user_uuid,$val->uuid,'','你报名的活动'.$v->name.'，已结束,请记得提交心得',$v->uuid);
                }

            }
        }



    }
}
