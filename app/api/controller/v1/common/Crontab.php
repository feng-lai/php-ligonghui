<?php

namespace app\api\controller\v1\common;

use think\db\exception\DataNotFoundException;
use think\db\exception\ModelNotFoundException;
use think\exception\DbException;
use app\api\controller\Api;
use app\api\logic\common\UpdateCourseStatusLogic;
use app\api\logic\common\UpdateUserAvatarLogic;
use app\api\logic\common\UpdateAdminImgLogic;
use app\api\logic\common\DeleteImgLogic;
use app\api\logic\common\DeleteLogLogic;
use Exception;

class Crontab extends Api
{

    /**
     * 允许访问的方式列表，资源数组如果没有对应的方式列表，请不要把该方法写上，如user这个资源，客户端没有delete操作
     */
    public $restMethodList = 'get|post|options';

    /**
     * @param string $type
     * @throws DataNotFoundException
     * @throws ModelNotFoundException
     * @throws DbException
     * @throws \think\Exception
     */
    public function index($type = "")
    {
        switch ($type) {
            case 'UpdateCourseStatus':
                // 更新课程状态
                // /v1/common/Crontab?type=ResetCountersign
                // 每30秒执行一次
                UpdateCourseStatusLogic::sync();
                break;
            case 'UpdateUserAvatar':
                // 更新课程状态
                // /v1/common/Crontab?type=ResetCountersign
                // 每30秒执行一次
                UpdateUserAvatarLogic::sync();
                break;

            case 'UpdateAdminImg':
                // 更新课程状态
                // /v1/common/Crontab?type=ResetCountersign
                // 每30秒执行一次
                UpdateAdminImgLogic::sync();
                break;

            case 'DeleteImg':
                // 清除课程/心得图片
                // /v1/common/Crontab?type=DeleteImg
                // 每30秒执行一次
                DeleteImgLogic::sync();
                break;

            case 'DeleteLog':
                // 清除课程/心得图片
                // /v1/common/Crontab?type=DeleteImg
                // 每30秒执行一次
                DeleteLogLogic::sync();
                break;
        }
    }

    function getCurl($url)
    {
        try {
            $curlHandle = curl_init();
            curl_setopt($curlHandle, CURLOPT_URL, $url);
            curl_setopt($curlHandle, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curlHandle, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curlHandle, CURLOPT_SSL_VERIFYHOST, false);
            $result = curl_exec($curlHandle);
            curl_close($curlHandle);
            return $result;
        } catch (Exception $e) {
            return null;
        }
    }
}
