<?php

/**
 * Author Yacon
 * Date 2022/02/15 16:45
 */

namespace app\api\logic\common;

use app\api\model\Course;

use app\api\model\Feel;

use app\api\model\Evaluate;
class DeleteImgLogic
{

    public static function sync()
    {
        $date = new \DateTime();
        $date->modify('-18 months');
        $delete_time = $date->format('Y-m-d H:i:s');
        //清理18个月的心得/课程图片
        $course = Course::build()->whereNotNull('img')->where('create_time','<=',$delete_time)->column('img');
        $feel = Feel::build()->whereNotNull('img')->where('create_time','<=',$delete_time)->column('img');
        $eva = Evaluate::build()->whereNotNull('img')->where('create_time','<=',$delete_time)->column('img');
        $arr = array_unique(array_merge($course, $feel, $eva));
        $filePath = ROOT_PATH . 'public' . DS;
        foreach($arr as $v){
            $path =$filePath.str_replace('/',DS,$v);
            if(file_exists($path)){
                unlink($filePath.$v);
            }
        }
    }
}
