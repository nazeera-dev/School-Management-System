<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBoardMessageModel extends Model
{
    use HasFactory;
    protected $table = 'notice_board_message';

    public static function DeleteRecord($id)
    {
        NoticeBoardMessageModel::where('notice_board_id', $id)->delete();
    }
}
