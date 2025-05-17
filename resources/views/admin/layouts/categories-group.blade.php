<ul class="list-group list-group-flush">
    @foreach($categories as $category)
        <li class="list-group-item" style="border-bottom:none; border-right: 2px solid;	border-image: linear-gradient(to bottom, #1d1df2 , #2a2a39 , #1d1df2) 0 1;">
            <div class="d-flex acti">
                <strong>{{ $category->name }}</strong>
                <div>
                    <form action="{{ route('categories.destroy' , $category->id) }}" id="{{ $category->id }}-delete" method="Post">
                        @csrf
                        @method('delete')
                    </form>
                    <a href="" onclick="event.preventDefault(); document.getElementById('{{ $category->id }}-delete').submit()" class="actions btn btn-sm btn-danger">حذف</a>
                    <a href="{{ route('categories.edit' , $category->id) }}" class="actions btn btn-sm btn-primary">ویرایش</a>
                    <a href="{{ route('categories.create')}}?parent={{ $category->id }}" class="actions btn btn-sm btn-success">ثبت زیر دسته</a>
                </div>
            </div>
            @if($category->child->count())
                @include('admin.layouts.categories-group' , ['categories' => $category->child])
            @endif
        </li>
    @endforeach
</ul>