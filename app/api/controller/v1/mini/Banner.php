<?php

namespace app\api\controller\v1\mini;

use app\api\controller\Api;
use think\Exception;

/**
 * 轮播-控制器
 */
class Banner extends Api
{
    public $restMethodList = 'get';

    public function index()
    {
        $result = \app\api\model\Banner::build()->field('uuid,img,type,course_uuid,dsc')->order('sort','asc')->where(['is_deleted'=>1,'vis'=>1])->select();
        $this->render(200, ['result' => $result]);
    }

    public function read($id)
    {
        $result = \app\api\model\Banner::build()->field('uuid,img,type,course_uuid,dsc')->where(['uuid'=>$id])->find();
        $this->render(200, ['result' => $result]);
    }
}
