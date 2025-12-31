<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

//use app\api\logic\common\UploadBase64Logic;
use app\api\model\Contestant;
use app\api\model\ContestantImg;
use app\api\model\ContestantPoster;
use think\Db;
use think\Exception;
use think\Request;
use think\Route;

// 公共
Route::group(':version/common', function () {
    //定时器用
    Route::resource('Crontab', 'api/:version.common.Crontab');
    // 获取小程序二维码
    Route::resource('FetchQRCode', 'api/:version.common.FetchQRCode');
    // 获取小程序码
    Route::resource('GetQRCode', 'api/:version.common.GetQRCode');
    //上传文件
    Route::resource('Upload', 'api/:version.common.Upload');
    //上传文件，返回文件大小
    //Route::resource('UploadFile', 'api/:version.common.UploadFile');
    //上传Base64文件
    Route::resource('UploadBase64', 'api/:version.common.UploadBase64');
    // UE富文本编辑器文件上传
    Route::resource('UEUpload', 'api/:version.common.UEUpload');
    // 统一下单
    Route::resource('UnionOrderPayment', 'api/:version.common.UnionOrderPayment');
    // 统一下单-支付回调-用户端
    Route::resource('UnionOrderPaymentNotify', 'api/:version.common.UnionOrderPaymentNotify');
    // 统一下单-订单查询
    Route::resource('UnionOrderQuery', 'api/:version.common.UnionOrderQuery');
    // 统一下单-订单退款
    Route::resource('UnionOrderRefund', 'api/:version.common.UnionOrderRefund');
    // 微信登录
    Route::resource('WechatLogin', 'api/:version.common.WechatLogin');
    // 苹果登录
    Route::resource('IosLogin', 'api/:version.common.IosLogin');
    // 皮卡图片处理
    Route::resource('PicupShop', 'api/:version.common.PicupShop');
    // 腾讯电子签-回调
    Route::resource('EssCallback', 'api/:version.common.EssCallback');
    // 【临时接口】根据手机号清理用户信息
    Route::resource('ClearUser', 'api/:version.common.ClearUser');
    //密码登录
    Route::resource('LoginByPassword', 'api/:version.common.LoginByPassword');
    //验证码登录
    Route::resource('LoginByCode', 'api/:version.common.LoginByCode');
    //获取手机号
    Route::resource('GetMobile', 'api/:version.common.GetMobile');
    //获取手机号
    Route::resource('log', 'api/:version.common.Log');
    //cas单点登录
    Route::resource('Login', 'api/:version.common.Login');
    //cas单点登出
    Route::resource('LoginOut', 'api/:version.common.LoginOut');
    //钉钉免登
    Route::resource('DdLogin', 'api/:version.common.DdLogin');
});

// 用户端
Route::group(':version/mini', function () {
    // 用户信息
    Route::resource('User', 'api/:version.mini.User');
    // 我的拼课列表
    Route::resource('UserCourse', 'api/:version.mini.UserCourse');
    // 分类
    Route::resource('Cate', 'api/:version.mini.Cate');
    // 书院
    Route::resource('College', 'api/:version.mini.College');
    // 投诉建议
    Route::resource('Complaint', 'api/:version.mini.Complaint');
    // 拼团课程
    Route::resource('Course', 'api/:version.mini.Course');
    // 公告
    Route::resource('Notification', 'api/:version.mini.Notification');
    //签到
    Route::resource('Sign', 'api/:version.mini.Sign');
    //配置
    Route::resource('Config', 'api/:version.mini.Config');
    //订单
    Route::resource('Order', 'api/:version.mini.Order');
    //收藏
    Route::resource('Collect', 'api/:version.mini.Collect');
    //评价
    Route::resource('Evaluate', 'api/:version.mini.Evaluate');
    //签到
    Route::resource('Sign', 'api/:version.mini.Sign');
    //心得
    Route::resource('Feel', 'api/:version.mini.Feel');
    //消息
    Route::resource('Message', 'api/:version.mini.Message');
    //轮播
    Route::resource('Banner', 'api/:version.mini.Banner');
    //浏览记录
    Route::resource('Footprint', 'api/:version.mini.Footprint');
    //标签
    Route::resource('Tag', 'api/:version.mini.Tag');
});

// 管理端
Route::group(':version/cms', function () {
    // 拼课标签
    Route::resource('Tag', 'api/:version.cms.Tag');
    // 拼课分类
    Route::resource('Cate', 'api/:version.cms.Cate');
    // 拼课分类设置首页显示不显示
    Route::resource('CateHomeVis', 'api/:version.cms.CateHomeVis');
    // 拼课分类上架下架
    Route::resource('CateVis', 'api/:version.cms.CateVis');
    // 拼课分类上移下移
    Route::resource('CateSort', 'api/:version.cms.CateSort');
    // 拼课课程
    Route::resource('Course', 'api/:version.cms.Course');
    // 拼课课程上架下架
    Route::resource('CourseVis', 'api/:version.cms.CourseVis');
    // 修改拼课课程最大最小成团数
    Route::resource('CourseMinMax', 'api/:version.cms.CourseMinMax');
    // 追加拼课课程最大成团数
    Route::resource('CourseMax', 'api/:version.cms.CourseMax');
    // 拼课课程取消
    Route::resource('CourseCancel', 'api/:version.cms.CourseCancel');
    // 拼课课程导出
    Route::resource('CourseExport', 'api/:version.cms.CourseExport');
    // 拼课课程导出（教师详情部分）
    Route::resource('CourseExport2', 'api/:version.cms.CourseExport2');
    // 拼课课程导出（数据分析部分）
    Route::resource('CourseExport3', 'api/:version.cms.CourseExport3');
    // 书院
    Route::resource('College', 'api/:version.cms.College');
    // 学生
    Route::resource('User', 'api/:version.cms.User');
    // 学生导出
    Route::resource('UserExport', 'api/:version.cms.UserExport');
    // 轮播
    Route::resource('Banner', 'api/:version.cms.Banner');
    // 轮播上架/下架
    Route::resource('BannerVis', 'api/:version.cms.BannerVis');
    // 管理员/教师
    Route::resource('Admin', 'api/:version.cms.Admin');
    // 管理员/教师权限设置
    Route::resource('AdminSetPermission', 'api/:version.cms.AdminSetPermission');
    // 管理员/教师当前用户信息
    Route::resource('AdminInfo', 'api/:version.cms.AdminInfo');
    // 菜单
    Route::resource('AdminMenu', 'api/:version.cms.AdminMenu');
    // 菜单设置是否启用
    Route::resource('AdminMenuVis', 'api/:version.cms.AdminMenuVis');
    // 角色
    Route::resource('AdminRole', 'api/:version.cms.AdminRole');
    // 日志
    Route::resource('AdminLog', 'api/:version.cms.AdminLog');
    Route::resource('AdminLogExport', 'api/:version.cms.AdminLogExport');
    // 管理员/教师导出
    Route::resource('AdminExport', 'api/:version.cms.AdminExport');
    // 管理员/教师CAS同步
    Route::resource('AdminSync', 'api/:version.cms.AdminSync');
    // 学生CAS同步
    Route::resource('UserSync', 'api/:version.cms.UserSync');
    // 报名信息
    Route::resource('Order', 'api/:version.cms.Order');
    // 学生详情报名信息导出
    Route::resource('OrderExport', 'api/:version.cms.OrderExport');
    // 课程详情报名信息导出
    Route::resource('OrderExport2', 'api/:version.cms.OrderExport2');
    // 课程详情签到信息导出
    Route::resource('OrderExport3', 'api/:version.cms.OrderExport3');
    // 签到信息
    Route::resource('Sign', 'api/:version.cms.Sign');
    // 签到信息导出
    Route::resource('SignExport', 'api/:version.cms.SignExport');
    // 学生详情心得
    Route::resource('Feel', 'api/:version.cms.Feel');
    // 学生详情心得导出
    Route::resource('FeelExport', 'api/:version.cms.FeelExport');
    // 课程详情心得
    Route::resource('CourseFeel', 'api/:version.cms.CourseFeel');
    // 课程详情心得导出
    Route::resource('CourseFeelExport', 'api/:version.cms.CourseFeelExport');
    // 评价
    Route::resource('Evaluate', 'api/:version.cms.Evaluate');
    // 评价导出
    Route::resource('EvaluateExport', 'api/:version.cms.EvaluateExport');
    // 评价导出
    Route::resource('Analysis', 'api/:version.cms.Analysis');
    // 年级
    Route::resource('Grade', 'api/:version.cms.Grade');
    // 班级
    Route::resource('Class', 'api/:version.cms.UserClass');
    // 需求建议
    Route::resource('Complaint', 'api/:version.cms.Complaint');
});

Route::miss('Error/index');
$request = Request::instance();
if ($request->method() === "OPTIONS") {
    exit(json_encode(array('error' => 200, 'message' => 'option true.')));
} elseif ($request->method() === "HEAD") {
    exit(json_encode(array('error' => 200, 'message' => 'option true.')));
}
return [
    '__pattern__' => [
        'name' => '\w+',
    ],


];
