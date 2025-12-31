<?php

namespace app\api\logic\cms;

use app\api\model\AdminLog;
use app\api\model\Cate;
use think\Exception;
use think\Db;

/**
 * 分类逻辑
 */
class CateLogic
{
    static public function cmsList($request, $userInfo)
    {
        $result = Cate::build()->field('uuid,sort,name,update_time,level,img,vis');
        if ($request['name']) $result = $result->where('name', 'like', '%' . $request['name'] . '%');
        if($request['level']) $result = $result->where('level', $request['level']);
        $result = $result->where('is_deleted', 1)->order('sort asc')->order('update_time desc')->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);
        foreach ($result as $v) {
            $child = Cate::build()->field('uuid,sort,name,update_time,level,img,vis')->where('pid', $v->uuid)->where('is_deleted', 1)->order('sort asc')->order('update_time desc')->select();
            if (count($child)) {
                foreach ($child as $val) {
                    $val->child = Cate::build()->field('uuid,sort,name,update_time,level,img,home_vis,vis')->where('pid', $val->uuid)->where('is_deleted', 1)->order('sort asc')->order('update_time desc')->select();
                }
            }
            $v->child = $child;
        }
        AdminLog::build()->add($userInfo['uuid'], '拼课分类', '查询列表', $request);
        return $result;
    }

    static public function cmsDetail($id, $userInfo)
    {
        $data = Cate::build()->where('uuid', $id)->where('is_deleted', 1)->findOrFail();
        $data->pid_name = Cate::build()->where('uuid', $data->pid)->where('is_deleted', 1)->value('name');
        AdminLog::build()->add($userInfo['uuid'], '拼课分类', '查询详情:' . $data->name, $id);
        return $data;
    }

    static public function cmsAdd($request, $userInfo)
    {
        try {
            $level = 1;
            if ($request['pid']) {
                $cate = Cate::build()->where('uuid', $request['pid'])->findOrFail();
                $level = $cate->level + 1;
            }
            //判断名称重复
            if (Cate::build()->where('level', $level)->where('name', $request['name'])->where('is_deleted', 1)->count()) {
                return ['msg' => '分类已存在'];
            }
            $data = [
                'uuid' => uuid(),
                'name' => $request['name'],
                'sort' => $request['sort'],
                'img' => $request['img'],
                'pid' => $request['pid'],
                'level' => $level,
                'create_time' => now_time(time()),
                'update_time' => now_time(time()),
            ];
            Cate::build()->insert($data);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类', '新增：' . $data['name'], $request);
            return $data['uuid'];
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsEdit($request, $userInfo, $uuid)
    {
        try {
            $user = Cate::build()->where('uuid', $uuid)->findOrFail();
            //判断名称重复
            if (Cate::build()->where('level', $user->level)->where('name', $request['name'])->where('is_deleted', 1)->where('uuid', '<>', $uuid)->count()) {
                return ['msg' => '分类已存在'];
            }
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类', '更新：' . $request['name'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static public function cmsDelete($id, $userInfo)
    {
        try {
            Cate::build()->whereIn('uuid', explode(',', $id))->update(['is_deleted' => 2]);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类', '删除：' . $id, $id);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function setVis($request, $userInfo, $uuid)
    {
        try {
            $text = '上架';
            if ($request['vis'] == 2) {
                $text = '下架';
            }
            $user = Cate::build()->where('uuid', $uuid)->findOrFail();
            $user->save($request);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类', $text . ':' . $user['name'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function setSort($request, $userInfo, $uuid)
    {
        try {
            $cate = Cate::build()->where('uuid', $uuid)->findOrFail();
            if ($request['type'] == 2) {
                $text = '下移';
                $where['sort'] = ['>', $cate->sort];
            } else {
                $text = '上移';
                $where['sort'] = ['<', $cate->sort];
            }
            //查询上一条/下一条数据
            $info = Cate::build()->where('level', $cate->level)->where('pid', $cate->pid)->where($where)->order('update_time desc')->find();
            if (!$info) {
                return ['msg' => '已是置顶/已是置底'];
            }

            //互换序号
            //更新上一条/下一条数据
            Cate::build()->where('uuid', $info->uuid)->update(['sort' => $cate->sort]);
            //更新目标数据
            Cate::build()->where('uuid', $uuid)->update(['sort' => $info->sort]);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类', $text . ':' . $cate['name'], $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }

    static function homeVis($request, $userInfo)
    {
        try {
            $cate = Cate::build()->where('uuid', $request['uuid'])->where('level',3)->findOrFail();
            if(!$request['home_vis']){
                return ['msg'=>'home_vis不能为空'];
            }
            $text = '设置首页上架：'. $cate->name;
            if($request['home_vis'] == 2){
                $text = '设置首页下架：'.$cate->name;
            }
            $cate->save(['home_vis'=>$request['home_vis']]);
            AdminLog::build()->add($userInfo['uuid'], '拼课分类',$text, $request);
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), 500);
        }
    }
}
