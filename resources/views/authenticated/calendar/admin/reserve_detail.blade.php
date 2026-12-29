<x-sidebar>
<div class="vh-100 d-flex" style="align-items:center; justify-content:center;">
  <div class="w-50 m-auto h-75">
    <p>
        <span>日：{{ $date }}</span>
        <span class="ml-3">部：{{ $part }}</span>
    </p>

    <!-- 予約している人数を表示する -->
    <p>
       予約人数：
       {{ $reservePersons->sum(function ($reservePerson) {
            return $reservePerson->users->count();
        }) }}人
    </p>

    <div class="h-75 border">
      <table class="w-100">
        <tr class="text-center">
          <th class="w-25">ID</th>
          <th class="w-25">名前</th>
          <th class="w-25">予約場所</th>
        </tr>

        <!-- 予約しているユーザーの情報を表示する -->
        @foreach($reservePersons as $reservePerson)
          @foreach($reservePerson->users as $user)
            <tr class="text-center">
              <td class="w-25">{{ $user->id }}</td>
              <td class="w-25">{{ $user->over_name }} {{ $user->under_name }}</td>
              <td class="w-25">リモート</td>
            </tr>
          @endforeach
        @endforeach
      </table>
    </div>
  </div>
</div>
</x-sidebar>
