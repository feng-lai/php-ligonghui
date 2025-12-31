<?php

namespace app\common\validate;

use think\Validate;

/**
 * 登陆-校验
 * User: Yacon
 * Date: 2022-07-20
 * Time: 13:25
 */
class LoginByCode extends Validate
{
  protected $rule = [
    'mobile' => 'require',
    'code' => 'require',
  ];

  protected $field = [
    'mobile' => '账号',
    'code' => '验证码',
  ];

  protected $message = [];

  protected $scene = [
    'list' => [],
    'save' => ['mobile', 'code'],
    'edit' => [],
  ];
}
