$(function(){

    // 予約済みボタンをクリックしたときの処理
    $('.cancel-modal-open').on('click', function(){

        // ボタンから予約日・部数・予約情報を取得する
        const reserveDate = $(this).data('date');
        const reservePart = $(this).data('part');
        const reserveValue = $(this).data('reserve');

        // モーダルに予約日と部数を表示する
        $('#cancelDate').text(reserveDate);
        $('#cancelPart').text(reservePart);

        // 前回設定した予約枠IDを削除する
        $('#deleteParts').find('input[name="reserve_setting_id"]').remove();

        // キャンセル対象の予約枠IDをフォームに設定する
        $('#deleteParts').append(
           $('<input>', {
               type: 'hidden',
               name: 'reserve_setting_id',
               value: reserveValue
           })
        );

        // モーダルを表示する
        $('#cancelConfirmModal').modal('show');
    });

});
