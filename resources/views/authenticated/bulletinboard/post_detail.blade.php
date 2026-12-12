<x-sidebar>
<div class="vh-100 d-flex">
  <div class="w-50 mt-5">
    <div class="m-3 detail_container">
      <div class="p-3">
        <div class="detail_inner_head">
          <div>
          </div>
          <div>
              {{-- 自分の投稿の場合のみ編集・削除ボタンを表示する --}}
              @if ($post->user_id == Auth::id())
                  <span class="edit-modal-open" post_title="{{ $post->post_title }}" post_body="{{ $post->post }}" post_id="{{ $post->id }}">編集</span>
                  <a href="#" class="delete-modal-open">削除</a>
              @endif
          </div>
        </div>

        <div class="contributor d-flex">
          <p>
            <span>{{ $post->user->over_name }}</span>
            <span>{{ $post->user->under_name }}</span>
            さん
          </p>
          <span class="ml-5">{{ $post->created_at }}</span>
        </div>
        <div class="detsail_post_title">{{ $post->post_title }}</div>
        <div class="mt-3 detsail_post">{{ $post->post }}</div>
      </div>
      <div class="p-3">
        <div class="comment_container">
          <span class="">コメント</span>
          @foreach($post->postComments as $comment)
          <div class="comment_area border-top">
            <p>
              <span>{{ $comment->commentUser($comment->user_id)->over_name }}</span>
              <span>{{ $comment->commentUser($comment->user_id)->under_name }}</span>さん
            </p>
            <p>{{ $comment->comment }}</p>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  <div class="w-50 p-3">
    <div class="comment_container border m-5">
      <div class="comment_area p-3">
        <p class="m-0">コメントする</p>
        {{-- コメント入力欄 --}}
        <textarea class="w-100" name="comment" form="commentRequest">{{ old('comment') }}</textarea>

        {{-- コメントのバリデーションエラーを表示する --}}
        @error('comment')
            <p class="text-danger">{{ $message }}</p>
        @enderror

        <input type="hidden" name="post_id" form="commentRequest" value="{{ $post->id }}">
        <input type="submit" class="btn btn-primary" form="commentRequest" value="投稿">
        <form action="{{ route('comment.create') }}" method="post" id="commentRequest">{{ csrf_field() }}</form>
      </div>
    </div>
  </div>
</div>
<div class="modal js-modal">
  <div class="modal__bg js-modal-close"></div>
  <div class="modal__content">
    <form action="{{ route('post.edit') }}" method="post">
      <div class="w-100">
        <div class="modal-inner-title w-50 m-auto">
            <input type="text" name="post_title" placeholder="タイトル" class="w-100"
                value="{{ old('post_title', $post->post_title) }}">

            @error('post_title')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="modal-inner-body w-50 m-auto pt-3 pb-3">
            <textarea placeholder="投稿内容" name="post_body" class="w-100">{{ old('post_body', $post->post) }}</textarea>

            @error('post_body')
                <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
        <div class="w-50 m-auto edit-modal-btn d-flex">
          <a class="js-modal-close btn btn-danger d-inline-block" href="">閉じる</a>
          <input type="hidden" class="edit-modal-hidden" name="post_id" value="">
          <input type="submit" class="btn btn-primary d-block" value="編集">
        </div>
      </div>
      {{ csrf_field() }}
    </form>
  </div>
</div>
{{-- 削除確認モーダル --}}
<div class="modal delete-modal">
    <div class="modal__bg delete-modal-close"></div>
    <div class="modal__content">
        <div class="w-100 p-3 text-center">
            <p>この投稿を削除します。よろしいでしょうか？</p>

            <div class="d-flex justify-content-center">
                <a href="#" class="delete-modal-close btn btn-secondary mr-3">キャンセル</a>
                <a href="{{ route('post.delete', ['id' => $post->id]) }}" class="btn btn-danger">削除する</a>
            </div>
        </div>
    </div>
</div>
{{-- バリデーションエラー時に編集モーダルを再表示する --}}
@if ($errors->has('post_title') || $errors->has('post_body'))
    <script>
        // ページ内のJavaScript読み込み完了後に編集モーダルを表示する
        window.addEventListener('load', function () {
            if (window.jQuery) {
                $('.js-modal').fadeIn();
            }
        });
    </script>
@endif
</x-sidebar>
