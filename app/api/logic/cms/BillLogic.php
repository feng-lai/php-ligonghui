<?php

namespace app\api\logic\cms;

use app\api\model\AdminLog;
use app\api\model\Bill;
use app\api\model\Order;
use think\Exception;
use think\Db;

/**
 * 平台流水逻辑
 * User: Yacon
 * Date: 2022-08-11
 * Time: 21:24
 */
class BillLogic
{
  static public function cmsList($request,$userInfo)
  {
    $result = Bill::build()->field('bill_sn,type,create_time,price,coins,pay_type,order_sn');
    if($request['type']) $result = $result->where('type',$request['type']);
    if($request['pay_type']) $result = $result->where('pay_type',$request['pay_type']);
    if($request['start_time']) $result = $result->where('create_time','>=',$request['start_time']);
    if($request['end_time']) $result = $result->where('create_time','<=',$request['end_time'].'24:00:00');
    if($request['cost_type']){
      if($request['cost_type'] == 1){
        //收入
        $result = $result->where('type','in','1,8')->where('pay_type','in',[2,3,4]);
      }elseif ($request['cost_type'] == 2){
        //支出
        $result = $result->where('type','in','4,9');
      }else{
        throw new Exception('cost_type只能为1或2', 500);
      }
    }
    $result = $result->where('type','in',[1,4,8,9])->where('pay_type','in',[2,3,4])->order('create_time desc')->paginate(['list_rows' => $request['page_size'], 'page' => $request['page_index']]);
    foreach($result as $v){
      if(in_array($v->type,[1,8])){
        $v->cost_type = 1;
      }else{
        $v->cost_type = 2;
      }
      if($v->order_sn){
        $v->trade_no = Order::build()->where('order_sn',$v->order_sn)->value('trade_no');
      }else{
        $v->trade_no = '';
      }
    }
    AdminLog::build()->add($userInfo['uuid'], '平台流水管理','查询列表');
    return $result;
  }

  static public function cmsDetail($id,$userInfo)
  {
    $data['income'] = Bill::build()->where('type','in',[1,8])->where('pay_type','in',[2,3,4])->sum('price');
    $data['month_income'] = Bill::build()->where('type','in',[1,8])->where('pay_type','in',[2,3,4])->whereTime('create_time', 'month')->sum('price');
    AdminLog::build()->add($userInfo['uuid'], '平台流水管理','查询统计');
    return $data;
  }

   static public function cmsAdd($request,$userInfo){
     try {
       //最多6个
       if(RechangeSet::build()->count() >= 6){
         throw new Exception('最多添加6条配置', 500);
       }

       $data = [
         'uuid' => uuid(),
         'price'=>$request['price'],
         'coins'=>$request['coins'],
         'create_time' => now_time(time()),
         'update_time' => now_time(time()),
       ];
       RechangeSet::build()->insert($data);
       AdminLog::build()->add($userInfo['uuid'], '充值配置管理','新增：'.$data['coins']);
       return $data['uuid'];
     } catch (Exception $e) {
         throw new Exception($e->getMessage(), 500);
     }
   }

  static public function cmsEdit($request,$userInfo)
  {
    try {
      $user = RechangeSet::build()->where('uuid', $request['uuid'])->findOrFail();
      $user->save($request);
      AdminLog::build()->add($userInfo['uuid'], '充值配置管理','更新：'.$user->coins);
      return true;
    } catch (Exception $e) {
      throw new Exception($e->getMessage(), 500);
    }
  }

   static public function cmsDelete($id,$userInfo){
     try {
       $data = RechangeSet::build()->where('uuid',$id)->findOrFail();
       $data->delete();
       AdminLog::build()->add($userInfo['uuid'], '充值配置管理','删除：'.$data->coins);
       return true;
     } catch (Exception $e) {
         throw new Exception($e->getMessage(), 500);
     }
   }
}
