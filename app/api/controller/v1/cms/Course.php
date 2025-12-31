<?php

namespace app\api\controller\v1\cms;

use app\api\controller\Api;
use think\Exception;
use app\api\logic\cms\CourseLogic;

/**
 * 课程-控制器
 */
class Course extends Api
{
    public $restMethodList = 'get|post|put|delete';


    public function _initialize()
    {
        parent::_initialize();
        $this->userInfo = $this->cmsValidateToken();
    }

    public function index()
    {
        $request = $this->selectParam([
            'name',
            'admin_uuid',
            'begin',
            'status',
            'college_uuid',
            'vis',
            'page_size' => 10,
            'page_index' => 1,
            'start_time',
            'end_time',
            'admin_name',
            'cate_uuid'
        ]);
        $result = CourseLogic::cmsList($request, $this->userInfo);

        $this->render(200, ['result' => $result]);
    }

    public function read($id)
    {
        $result = CourseLogic::cmsDetail($id, $this->userInfo);
        $this->render(200, ['result' => $result]);
    }

    public function save()
    {
        $request = $this->selectParam([
            'name',
            'img',
            'cate_uuid',
            'tag',
            'dsc',
            'admin_uuid',
            'min',
            'max',
            'begin',
            'end',
            'class_begin',
            'class_end',
            'address',
            'note',
            'sp_info',
            'college'
        ]);
        $this->check($request, "Course.save");
        $result = CourseLogic::cmsAdd($request, $this->userInfo);
        if (isset($result['msg'])) {
            $this->returnmsg(400, [], [], '', '', $result['msg']);
        } else {
            $this->render(200, ['result' => $result]);
        }
    }

    public function update($id)
    {
        $request = $this->selectParam([
            'name',
            'img',
            'cate_uuid',
            'tag',
            'dsc',
            'admin_uuid',
            'min',
            'max',
            'begin',
            'end',
            'class_begin',
            'class_end',
            'address',
            'note',
            'sp_info',
            'college',
            'status'
        ]);
        $this->check($request, "Course.save");
        $result = CourseLogic::cmsEdit($request, $this->userInfo, $id);
        if (isset($result['msg'])) {
            $this->returnmsg(400, [], [], '', '', $result['msg']);
        } else {
            $this->render(200, ['result' => $result]);
        }
    }

    public function delete($id)
    {
        $result = CourseLogic::cmsDelete($id, $this->userInfo);
        if (isset($result['msg'])) {
            $this->returnmsg(400, [], [], '', '', $result['msg']);
        } else {
            $this->render(200, ['result' => $result]);
        }
    }

}
