@component('admin.layouts.content', ['title' => 'داشبورد'])

<div class="container mt-5" dir="rtl">
    <h2 class="mb-4 text-end">پنل مدیریت</h2>

    <div class="row">
        <!-- User Info Card -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-end">
                    اطلاعات کاربر
                </div>
                <div class="card-body text-end">
                    <p><strong>آیدی:</strong> {{ $user->id }}</p>
                    <p><strong>نام کاربری:</strong> {{ $user->name }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent
