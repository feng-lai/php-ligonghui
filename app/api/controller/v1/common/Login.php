<?php

namespace app\api\controller\v1\common;

use app\api\controller\Api;
use app\api\logic\common\LoginLogic;
use think\Exception;
use app\api\logic\common\loginByCodeLogic;

/**
 * 登录-控制器
 */
class Login extends Api
{
    public $restMethodList = 'get';

    public function index()
    {
        $request = $this->selectParam([
            'url',
            'type'=>1
        ]);
        if(!$request['url']){
            $this->returnmsg(400, [], [], '', '', 'url不能为空');
        }
        $result = LoginLogic::cmsList($request);
        if (isset($result['msg'])) {
            $this->returnmsg(400, [], [], '', '', $result['msg']);
        } else {
            $this->render(200, ['result' => $result]);
        }
    }

    public function read($id)
    {
        $request = $this->selectParam([
            'type'=>1
        ]);
        if(!$request['type']){
            $this->returnmsg(400, [], [], '', '', 'type不能为空');
        }
        $result = LoginLogic::_getToken($request,$id);
        if (isset($result['msg'])) {
            $this->returnmsg(400, [], [], '', '', $result['msg']);
        } else {
            $this->render(200, ['result' => $result]);
        }
    }
}
