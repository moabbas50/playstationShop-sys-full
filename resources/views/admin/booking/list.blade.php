@extends('admin.layouts.layout')
@section('content')
    <section class="section">
        <div class="row">
            <div class="pagetitle text-center">
                <img width="250" src="{{ url('assets/img/33.jpg') }}" alt="">
                <br><br>
            </div>

            <div class="col-lg-12">
                @if (Session::has('status'))
                    <div class="alert alert-success">
                        {{ Session::get('status') }}
                    </div>
                @endif
                <div class="card text-bg-secondary">
                    <div class="card-body">
                        <h5 class="card-title">عرض جميع توقيتات الاجهزه</h5>

                        <!-- Filter Form -->
                        <form method="GET" action="{{ route('get_booking') }}" class="mb-3 d-flex gap-2">
                            <select name="date_filter" class="form-select" onchange="this.form.submit()">
                                <option value="today" {{ ($dateFilter ?? 'today') == 'today' ? 'selected' : '' }}>اليوم
                                </option>
                                <option value="yesterday" {{ $dateFilter == 'yesterday' ? 'selected' : '' }}>أمس</option>
                                <option value="thisMonth" {{ $dateFilter == 'thisMonth' ? 'selected' : '' }}>الشهر الحالي
                                </option>
                                <option value="lastMonth" {{ $dateFilter == 'lastMonth' ? 'selected' : '' }}>الشهر الماضي
                                </option>
                                <option value="allDate" {{ $dateFilter == 'allDate' ? 'selected' : '' }}>كل الأيام</option>
                            </select>
                            <input type="date" name="custom_date" value="{{ $customDate ?? '' }}" class="form-control"
                                onchange="this.form.submit()">
                        </form>

                        <!-- Table -->
                        <table class="table table-dark ">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم المستخدم</th>
                                    <th>اسم الجهاز</th>
                                    <th>بداية الوقت</th>
                                    <th>نهاية الوقت</th>
                                    <th>المدة<br>(دقيقة:ساعة)</th>
                                    <th>التكلفة</th>
                                    <th>
                                        <a
                                            href="{{ route(
                                                'get_booking',
                                                array_merge(request()->all(), [
                                                    'sort_by' => 'created_at',
                                                    'booking' => $sortBy === 'created_at' && $bookingOrder === 'asc' ? 'desc' : 'asc',
                                                ]),
                                            ) }}">
                                            التاريخ
                                            @if ($sortBy === 'created_at')
                                                @if ($bookingOrder === 'asc')
                                                    ↑
                                                @else
                                                    ↓
                                                @endif
                                            @endif
                                        </a>
                                    </th>
                                    <th >توقيتات الجهاز (Logs)</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bookings as $item)
                                    @php
                                        $hours = floor($item->total_time);
                                        $minutes = round(($item->total_time - $hours) * 60);
                                        if ($minutes == 60) {
                                            $hours++;
                                            $minutes = 0;
                                        }
                                        $duration = sprintf('%02d:%02d', $hours, $minutes);
                                    @endphp
                                    <tr>
                                        <td><i class="bi bi-dot"></i></td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->playStation->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->start_time)->format('h:i A') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->end_time)->format('h:i A') }}</td>
                                        <td>{{ $duration }}</td>
                                        <td>{{ $item->amount }}</td>
                                        <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            @foreach ($item->playstation->logs as $log)
                                                @if ($log->start_time <= $item->start_time && $log->end_time >= $item->end_time)
                                                    <div class="d-flex  justify-content-bettwen">
                                                        <span class="text-info">
                                                            {{ \Carbon\Carbon::parse($log->start_time)->format('h:i A') }}</span>
                                                        <span class="text-primary"> -
                                                            {{ \Carbon\Carbon::parse($log->end_time)->format('h:i A') ?? 'جاري العمل' }}
                                                        </span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-danger">لا توجد بيانات</td>
                                    </tr>
                                @endforelse

                                <tr>
                                    <th>إجمالي الدخل</th>
                                    <td colspan="6"></td>
                                    <td>{{ $totalAmount }}</td>

                                </tr>
                            </tbody>
                        </table>

                        <!-- Pagination -->
                        {{ $bookings->appends(request()->all())->links() }}

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
