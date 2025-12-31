<?php

namespace app\common\validate;

use think\Validate;

/**
 * 拼课分类-校验
 */
class Cate extends Validate
{
  protected $rule = [
      'name' => 'require',
      'sort'=>'require',
      'pid'=>'require',
      'img'=>'require',
      'vis'=>'require',
      'type'=>'require'
  ];

  protected $field = [
      'name' => '名称',
      'sort' => '序号',
      'pid'=>'父级uuid',
      'img'=>'封面',
      'vis'=>'上架/下架',
      'type'=>'上移/下移'
  ];

  protected $message = [];

  protected $scene = [
    'list' => [],
    'save' => ['name'],
    'update' => ['name','sort'],
      'vis'=>['vis'],
      'sort'=>['type']
  ];
}
