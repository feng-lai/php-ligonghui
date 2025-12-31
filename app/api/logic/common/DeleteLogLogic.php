<?php

/**
 * Author Yacon
 * Date 2022/02/15 16:45
 */

namespace app\api\logic\common;

use think\Db;

class DeleteLogLogic
{

    public static function sync()
    {
        Db::name('admin_log')->delete(true);
    }
}
