<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class NoticeBoardModel extends Model
{
    use HasFactory;
    protected $table = 'notice_board';

    public static function getSingle($id)
    {
        return self::find($id);
    }


    static public function getRecord()
    {
        $return = self::select('notice_board.*', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'notice_board.created_by');

        if (!empty(request()->get('title'))) {
            $return = $return->where('notice_board.title', 'like', '%' . trim(
                request()->get('title')
            ) . '%');
        }

        // if (!empty(request()->get('notice_date_from'))) {
        //     $return = $return->where('notice_board.notice_date', '>=', request()->get('notice_date_from'));
        // }

        // if (!empty(request()->get('notice_date_to'))) {
        //     $return = $return->where('notice_board.notice_date', '<=', request()->get('notice_date_to'));
        // }


        // if (!empty(request('publish_date_from'))) {
        //     $return = $return->where('notice_board.publish_date', '>=', request()->get('publish_date_from'));
        // }

        // if (!empty(request('publish_date_to'))) {
        //     $return = $return->where('notice_board.publish_date', '<=', request()->get('publish_date_to'));
        // }

        if (filled(request('notice_date_from'))) {
            $return->whereDate('notice_board.notice_date', '>=', Carbon::parse(request('notice_date_from'))->startOfDay());
        }

        if (filled(request('notice_date_to'))) {
            $return->whereDate('notice_board.notice_date', '<=', Carbon::parse(request('notice_date_to'))->endOfDay());
        }

        if (filled(request('publish_date_from'))) {
            $return->whereDate('notice_board.publish_date', '>=', Carbon::parse(request('publish_date_from'))->startOfDay());
        }

        if (filled(request('publish_date_to'))) {
            $return->whereDate('notice_board.publish_date', '<=', Carbon::parse(request('publish_date_to'))->endOfDay());
        }

        if (!empty(request('message_to'))) {
            $return = $return->join('notice_board_message', 'notice_board_message.notice_board_id', '=', 'notice_board.id');
            $return = $return->where('notice_board_message.message_to', '=', request('message_to'));
        }



        $return = $return->orderBy('notice_board.id', 'desc')
            ->paginate(5);

        return $return;
    }

    public static function getRecordUser($message_to)
    {
        $return = NoticeBoardModel::select('notice_board.*', 'users.name as created_by_name')
            ->join('users', 'users.id', '=', 'notice_board.created_by');
        $return = $return->join('notice_board_message', 'notice_board_message.notice_board_id', '=', 'notice_board.id');


        if (!empty(request()->get('title'))) {
            $return = $return->where('notice_board.title', 'like', '%' . trim(
                request()->get('title')
            ) . '%');
        }



        if (filled(request('notice_date_from'))) {
            $return->whereDate('notice_board.notice_date', '>=', Carbon::parse(request('notice_date_from'))->startOfDay());
        }

        if (filled(request('notice_date_to'))) {
            $return->whereDate('notice_board.notice_date', '<=', Carbon::parse(request('notice_date_to'))->endOfDay());
        }


        $return = $return->where('notice_board.publish_date', '<=', date('Y-m-d'));

        $return = $return->where('notice_board_message.message_to', '=', $message_to);

        $return = $return->orderBy('notice_board.id', 'desc')
            ->paginate(5);

        return $return;
    }

    public static function getRecordUserCount($message_to)
    {
        $return = NoticeBoardModel::select('notice_board.id')
            ->join('users', 'users.id', '=', 'notice_board.created_by');
        $return = $return->join('notice_board_message', 'notice_board_message.notice_board_id', '=', 'notice_board.id');

        $return = $return->where('notice_board.publish_date', '<=', date('Y-m-d'));

        $return = $return->where('notice_board_message.message_to', '=', $message_to)
            ->count();

        return $return;
    }


    public function getMessage()
    {
        return $this->hasMany(NoticeBoardMessageModel::class, "notice_board_id");
    }

    public function getMessageToSingle($notice_board_id, $message_to)
    {
        return NoticeBoardMessageModel::where('notice_board_id', $notice_board_id)
            ->where('message_to', $message_to)
            ->first();
    }
}
