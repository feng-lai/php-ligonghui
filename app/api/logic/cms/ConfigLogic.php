<?php

namespace app\api\logic\cms;

use app\api\model\AdminLog;
use app\api\model\Config;
use think\Exception;
use think\Db;

/**
 * 配置-逻辑
 * User: Yacon
 * Date: 2022-08-11
 * Time: 21:24
 */
class ConfigLogic
{
  static public function cmsList($request,$userInfo)
  {
    $result = Config::build();
    if($request){
      $result = $result->where('key','in',$request);
    }
    $result = $result->select();
    AdminLog::build()->add($userInfo['uuid'], '积分配置以及关于我们','查询列表');
    return $result;
  }

  static public function cmsDetail($id,$userInfo)
  {
    $data = Config::build()
      ->where('key', $id)
      ->field('*')
      ->find();
    AdminLog::build()->add($userInfo['uuid'], '积分配置以及关于我们','查看详情：'.$data->value);
    return $data;
  }

   static public function cmsAdd($request,$userInfo){
     try {
       $data = [
         'uuid' => uuid(),
         'content'=>$request['content'],
         'create_time' => now_time(time()),
         'update_time' => now_time(time()),
       ];
       Config::build()->insert($data);

       return $data['uuid'];
     } catch (Exception $e) {
         throw new Exception($e->getMessage(), 500);
     }
   }

  static public function cmsEdit($request,$userInfo)
  {
    try {
      $data = Config::build()->where('key', $request['key'])->findOrFail();
      $data->save(['value'=>$request['value']]);
      AdminLog::build()->add($userInfo['uuid'], '积分配置以及关于我们','更新：'.$data->value);
      return true;
    } catch (Exception $e) {
      throw new Exception($e->getMessage(), 500);
    }
  }

   static public function cmsDelete($id,$userInfo){
     try {
       $data = Config::build()->where('uuid', $id)->findOrFail();
       $data->save(['delete'=>1]);
       return true;
     } catch (Exception $e) {
         throw new Exception($e->getMessage(), 500);
     }
   }
}
