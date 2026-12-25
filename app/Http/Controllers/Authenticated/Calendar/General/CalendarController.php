<?php

namespace App\Http\Controllers\Authenticated\Calendar\General;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Calendars\General\CalendarView;
use App\Models\Calendars\ReserveSettings;
use App\Models\Calendars\Calendar;
use App\Models\USers\User;
use Auth;
use DB;

class CalendarController extends Controller
{
    public function show(){
        $calendar = new CalendarView(time());
        return view('authenticated.calendar.general.calendar', compact('calendar'));
    }

    public function reserve(Request $request){
        DB::beginTransaction();
        try{
            // 予約する部数と日付を配列で取得する
            $getPart = $request->input('getPart', []);
            $getDate = $request->input('getData', []);

            // 日付と部数を同じ添字で確認し、選択された予約だけを登録する
            $reserveDays = [];
            foreach($getDate as $index => $date){
                $part = $getPart[$index] ?? null;

                if(!empty($part)){
                       $reserveDays[$date] = $part;
                }
            }
            foreach($reserveDays as $key => $value){
                $reserve_settings = ReserveSettings::where('setting_reserve', $key)->where('setting_part', $value)->first();
                $reserve_settings->decrement('limit_users');
                $reserve_settings->users()->attach(Auth::id());
            }
            DB::commit();
        }catch(\Exception $e){
            DB::rollback();
        }
        return redirect()->route('calendar.general.show', ['user_id' => Auth::id()]);
    }

    // 予約をキャンセルする
    public function delete(Request $request){
        DB::beginTransaction();

        try{
            // キャンセル対象の予約枠IDを取得する
            $reserveSettingId = $request->input('reserve_setting_id');

            // ログイン中のユーザーが予約した予約枠を取得する
            $reserveSetting = ReserveSettings::where('id', $reserveSettingId)
                ->whereHas('users', function($query){
                    $query->where('users.id', Auth::id());
                })
                ->firstOrFail();

            // 予約者との紐づけを解除する
            $reserveSetting->users()->detach(Auth::id());

            // 予約可能枠を1つ戻す
            $reserveSetting->increment('limit_users');

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
        }

        // スクール予約画面に戻る
        return redirect()->route('calendar.general.show', ['user_id' => Auth::id()]);
    }
}
