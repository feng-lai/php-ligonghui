<?php

namespace app\common\validate;

use think\Validate;

/**
 * 后台用户-校验
 * User:
 * Date: 2022-07-20
 * Time: 13:25
 */
class Admin extends Validate
{
  protected $rule = [
    'level' => 'require',
    'role_uuid' => 'require',
    'college_uuid' => 'require',
  ];

  protected $field = [
    'level' => '权限等级',
    'college_uuid' => '书院uuid',
    'role_uuid' => '角色uuid',
  ];

  protected $message = [];

  protected $scene = [
    'list' => [],
    'set_permission' => ['level', 'college_uuid','role_uuid'],
    'edit' => [],
  ];
}
