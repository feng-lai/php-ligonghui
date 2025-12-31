<?php

namespace app\common\validate;

use think\Validate;

/**
 * 轮播-校验
 */
class Banner extends Validate
{
  protected $rule = [
      'sort'=>'require|number',
      'img'=>'require',
      'type'=>'require|number'
  ];

  protected $field = [
      'sort' => '序号',
      'img'=>'图片',
      'type'=>'跳转类型'
  ];

  protected $message = [];

  protected $scene = [
    'list' => [],
    'save' => ['sort','img','type'],
    'update' => ['sort','img','type'],
  ];
}
