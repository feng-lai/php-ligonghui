<?php

namespace app\api\logic\cms;

use app\api\model\AdminLog;
use app\api\model\Banner;
use think\Exception;
use think\Db;

/**
 * 轮播逻辑
 */
class BannerLogic
{
    static public function cmsList($request, $userInfo)
    {
        $result = Banner::build();
        if ($request['vis']) $result = $result->where('vis', '=', $request['vis']);
        $result = $result->where('is_deleted', 1)->order('sort asc')->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);
        AdminLog::build()->add($userInfo['uuid'], '轮播', '查询列表', $request);
        return $result;
    }

    static public function cmsDetail($id, $userInfo)
    {
        $data = Banner::build()->where('uuid', $id)->where('is_deleted', 1)->findOrFail();
        AdminLog::build()->add($userInfo['uuid'], '轮播', '查询详情:' . $data->uuid, $id);
        return $data;
    }

    static public function cmsAdd($request, $userInfo)
    {
        try {
            if($request['type'] == 1){
                if(!$request['dsc']){
                    return ['msg'=>'详情不能为空'];
                }
            }
            if($request['type'] == 2){
                if(!$request['course_uuid']){
                    return ['msg'=>'请选择要跳转的课程'];
                }
            }
            $data = [
                'uuid' => uuid(),
                'img' => $request['img'],
                'course_uuid' => $request['course_uuid'],
                'dsc' => $request['dsc'],
                'type' => $request['type'],
                'sort' => $request['sort'],
                'create_time' => now_time(time()),
                'update_time' => now_time(time()),
            ];
            Banner::build()->insert($data);
            AdminLog::build()->add($userInfo['uuid'], '轮播', '新增：' . $data['uuid'], $request);
            return $data['uuid'];
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsEdit($request, $userInfo, $uuid)
    {
        try {
            if($request['type'] == 1){
                if(!$request['dsc']){
                    return ['msg'=>'详情不能为空'];
                }
            }
            if($request['type'] == 2){
                if(!$request['course_uuid']){
                    return ['msg'=>'请选择要跳转的课程'];
                }
            }
            $user = Banner::build()->where('uuid', $uuid)->findOrFail();
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '轮播', '更新：' . $user['uuid'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsDelete($id, $userInfo)
    {
        try {
            Banner::build()->whereIn('uuid', explode(',', $id))->update(['is_deleted' => 2]);
            AdminLog::build()->add($userInfo['uuid'], '轮播', '删除：' . $id, $id);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function vis($request,$userInfo){
        if(!$request['vis']){
            return ['msg'=>'vis不能为空'];
        }
        $banner = Banner::build()->where('uuid',$request['uuid'])->where('is_deleted',1)->findOrFail();
        $text = '上架';
        if($request['vis'] == 2){
            $text = '下级架';
        }
        $banner->save(['vis'=>$request['vis']]);
        AdminLog::build()->add($userInfo['uuid'], '轮播', $text, $request);
        return true;
    }
}
