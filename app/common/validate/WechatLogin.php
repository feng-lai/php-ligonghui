<?php

namespace app\common\validate;

use think\Validate;

/**
 * 微信登录-校验
 * User: Yacon
 * Date: 2022-02-15
 * Time: 10:36
 */
class WechatLogin extends Validate
{
  protected $rule = [

  ];

  protected $field = [];

  protected $message = [];

  protected $scene = [
    'save' => [],
  ];
}
