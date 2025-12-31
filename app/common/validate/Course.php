<?php

namespace app\common\validate;

use think\Validate;

/**
 * 拼课课程-校验
 */
class Course extends Validate
{
    protected $rule = [
        'name' => 'require',
        'cate_uuid' => 'require',
        'tag' => 'require',
        'img' => 'require',
        'dsc' => 'require',
        'admin_uuid' => 'require',
        'min' => 'require|number',
        'max' => 'require|number',
        'begin' => 'require',
        'end' => 'require',
        'class_begin' => 'require',
        'class_end' => 'require',
        'address' => 'require',
        'sp_info' => 'require',
        'vis' => 'require'
    ];

    protected $field = [
        'name' => '课程名称',
        'cate_uuid' => '课程类型',
        'tag' => '课程标签',
        'img' => '课程封面',
        'dsc' => '课程详情',
        'admin_uuid' => '授课教师',
        'min' => '最少成团数',
        'max' => '最大成团数',
        'begin' => '拼课开始时间',
        'end' => '拼课结束时间',
        'class_begin' => '上课时间',
        'class_end' => '下课时间',
        'address' => '上课地点',
        'sp_info' => '赞助信息',
        'vis' => '上架/下架（1=上架 2=下架）'
    ];

    protected $message = [];

    protected $scene = [
        'list' => [],
        'save' => ['name', 'img', 'cate_uuid', 'tag', 'dsc', 'admin_uuid', 'min', 'max', 'begin', 'end', 'class_begin', 'class_end', 'address'],
        'update' => [],
        'vis' => ['vis'],
        'min_max'=>['min','max'],
        'max'=>['max']
    ];
}
