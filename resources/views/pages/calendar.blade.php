@extends('layouts.master')

@section('page-title', 'Təqvim')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>Təqvim</h1>
        <div class="page-actions">
            <button class="btn btn-primary" data-modal-open="eventModal" data-mode="create">
                <i data-lucide="plus"></i>
                <span>Yeni event</span>
            </button>
        </div>
    </section>

    <!-- Page content -->
    <section class="page-content">

        <div class="calendar-layout">

            <!-- Calendar Main -->
            <div class="calendar-main">
                <div class="card">
                    <!-- Calendar Header -->
                    <div class="calendar-header">
                        <div class="calendar-nav">
                            <button class="btn btn-outline btn-icon btn-sm" id="prevMonth">
                                <i data-lucide="chevron-left"></i>
                            </button>
                            <button class="btn btn-outline btn-icon btn-sm" id="nextMonth">
                                <i data-lucide="chevron-right"></i>
                            </button>
                        </div>
                        <h3 class="calendar-title" id="calendarTitle">Yanvar 2025</h3>
                        <div class="calendar-actions">
                            <button class="btn btn-outline btn-sm" id="todayBtn">Bu gün</button>
                        </div>
                    </div>

                    <!-- Calendar Grid -->
                    <div class="calendar-body">
                        <!-- Weekdays -->
                        <div class="calendar-weekdays">
                            <div class="calendar-weekday">Baz.e</div>
                            <div class="calendar-weekday">Ç.ax</div>
                            <div class="calendar-weekday">Çər</div>
                            <div class="calendar-weekday">C.ax</div>
                            <div class="calendar-weekday">Cümə</div>
                            <div class="calendar-weekday">Şən</div>
                            <div class="calendar-weekday">Bazar</div>
                        </div>

                        <!-- Days Grid -->
                        <div class="calendar-days" id="calendarDays">
                            <!-- JS ilə doldurulacaq -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar Sidebar -->
            <div class="calendar-sidebar">

                <!-- Mini Calendar / Selected Date -->
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="selected-date">
                            <span class="selected-date-day" id="selectedDay">29</span>
                            <div class="selected-date-info">
                                <span class="selected-date-weekday" id="selectedWeekday">Çərşənbə</span>
                                <span class="selected-date-full" id="selectedFull">Yanvar 2025</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Yaxınlaşan Eventlər</h4>
                    </div>
                    <div class="card-body p-0">
                        <div class="event-list" id="eventList">

                            <div class="event-item event-primary">
                                <div class="event-date">
                                    <span class="event-date-day">29</span>
                                    <span class="event-date-month">Yan</span>
                                </div>
                                <div class="event-info">
                                    <span class="event-title">Komanda görüşü</span>
                                    <span class="event-time">
                                        <i data-lucide="clock"></i>
                                        10:00 - 11:30
                                    </span>
                                </div>
                            </div>

                            <div class="event-item event-success">
                                <div class="event-date">
                                    <span class="event-date-day">30</span>
                                    <span class="event-date-month">Yan</span>
                                </div>
                                <div class="event-info">
                                    <span class="event-title">Layihə təqdimatı</span>
                                    <span class="event-time">
                                        <i data-lucide="clock"></i>
                                        14:00 - 15:00
                                    </span>
                                </div>
                            </div>

                            <div class="event-item event-warning">
                                <div class="event-date">
                                    <span class="event-date-day">02</span>
                                    <span class="event-date-month">Fev</span>
                                </div>
                                <div class="event-info">
                                    <span class="event-title">Son tarix: Hesabat</span>
                                    <span class="event-time">
                                        <i data-lucide="clock"></i>
                                        23:59
                                    </span>
                                </div>
                            </div>

                            <div class="event-item event-danger">
                                <div class="event-date">
                                    <span class="event-date-day">05</span>
                                    <span class="event-date-month">Fev</span>
                                </div>
                                <div class="event-info">
                                    <span class="event-title">Müştəri görüşü</span>
                                    <span class="event-time">
                                        <i data-lucide="clock"></i>
                                        09:00 - 10:00
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Event Categories -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h4 class="card-title">Kateqoriyalar</h4>
                    </div>
                    <div class="card-body">
                        <div class="event-categories">
                            <label class="event-category">
                                <input type="checkbox" checked>
                                <span class="category-color bg-primary"></span>
                                <span class="category-name">Görüşlər</span>
                            </label>
                            <label class="event-category">
                                <input type="checkbox" checked>
                                <span class="category-color bg-success"></span>
                                <span class="category-name">Təqdimatlar</span>
                            </label>
                            <label class="event-category">
                                <input type="checkbox" checked>
                                <span class="category-color bg-warning"></span>
                                <span class="category-name">Son tarixlər</span>
                            </label>
                            <label class="event-category">
                                <input type="checkbox" checked>
                                <span class="category-color bg-danger"></span>
                                <span class="category-name">Vacib</span>
                            </label>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- EVENT MODAL -->
    <div class="modal" id="eventModal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title" id="eventModalTitle">Yeni Event</h3>
                <button class="icon-btn" type="button" data-modal-close>
                    <i data-lucide="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="eventForm">

                    <div class="form-group">
                        <label class="form-label">Başlıq <span class="required">*</span></label>
                        <input type="text" class="form-control" name="title" id="eventTitle"
                            placeholder="Event başlığı">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Başlanğıc tarixi <span class="required">*</span></label>
                            <input type="date" class="form-control" name="start_date" id="eventStartDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Başlanğıc saatı</label>
                            <input type="time" class="form-control" name="start_time" id="eventStartTime">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Bitmə tarixi</label>
                            <input type="date" class="form-control" name="end_date" id="eventEndDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bitmə saatı</label>
                            <input type="time" class="form-control" name="end_time" id="eventEndTime">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kateqoriya</label>
                        <select class="form-select" name="category" id="eventCategory">
                            <option value="primary">Görüş</option>
                            <option value="success">Təqdimat</option>
                            <option value="warning">Son tarix</option>
                            <option value="danger">Vacib</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Təsvir</label>
                        <textarea class="form-control" name="description" id="eventDescription" rows="3"
                            placeholder="Event haqqında qeydlər..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-switch">
                            <input type="checkbox" name="all_day" id="eventAllDay">
                            <span class="switch-slider"></span>
                            <span class="switch-label">Bütün gün</span>
                        </label>
                    </div>

                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" type="button" data-modal-close>Ləğv et</button>
                <button class="btn btn-primary" type="button" id="eventSubmit">
                    <i data-lucide="check"></i>
                    <span>Yadda saxla</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        lucide.createIcons();

        // Calendar Data
        const months = ['Yanvar', 'Fevral', 'Mart', 'Aprel', 'May', 'İyun', 'İyul', 'Avqust', 'Sentyabr', 'Oktyabr',
            'Noyabr', 'Dekabr'
        ];
        const weekdays = ['Bazar', 'Bazar ertəsi', 'Çərşənbə axşamı', 'Çərşənbə', 'Cümə axşamı', 'Cümə', 'Şənbə'];

        let currentDate = new Date();
        let selectedDate = new Date();

        // Sample events
        const events = [{
                date: '2025-01-29',
                title: 'Komanda görüşü',
                category: 'primary'
            },
            {
                date: '2025-01-30',
                title: 'Layihə təqdimatı',
                category: 'success'
            },
            {
                date: '2025-02-02',
                title: 'Son tarix: Hesabat',
                category: 'warning'
            },
            {
                date: '2025-02-05',
                title: 'Müştəri görüşü',
                category: 'danger'
            },
        ];

        // Render Calendar
        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            // Update title
            document.getElementById('calendarTitle').textContent = `${months[month]} ${year}`;

            // Get first day of month and total days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const daysInPrevMonth = new Date(year, month, 0).getDate();

            // Adjust for Monday start (0 = Monday, 6 = Sunday)
            const startDay = firstDay === 0 ? 6 : firstDay - 1;

            let html = '';
            let dayCount = 1;
            let nextMonthDay = 1;

            // Calculate rows needed
            const totalCells = Math.ceil((startDay + daysInMonth) / 7) * 7;

            for (let i = 0; i < totalCells; i++) {
                let dayNum, isOtherMonth = false,
                    dateStr;

                if (i < startDay) {
                    // Previous month
                    dayNum = daysInPrevMonth - startDay + i + 1;
                    isOtherMonth = true;
                    const prevMonth = month === 0 ? 11 : month - 1;
                    const prevYear = month === 0 ? year - 1 : year;
                    dateStr = `${prevYear}-${String(prevMonth + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
                } else if (dayCount > daysInMonth) {
                    // Next month
                    dayNum = nextMonthDay++;
                    isOtherMonth = true;
                    const nextMonth = month === 11 ? 0 : month + 1;
                    const nextYear = month === 11 ? year + 1 : year;
                    dateStr = `${nextYear}-${String(nextMonth + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
                } else {
                    // Current month
                    dayNum = dayCount++;
                    dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(dayNum).padStart(2, '0')}`;
                }

                // Check if today
                const today = new Date();
                const isToday = !isOtherMonth && dayNum === today.getDate() && month === today.getMonth() && year === today
                    .getFullYear();

                // Check if selected
                const isSelected = !isOtherMonth && dayNum === selectedDate.getDate() && month === selectedDate
                .getMonth() && year === selectedDate.getFullYear();

                // Check for events
                const dayEvents = events.filter(e => e.date === dateStr);

                let classes = 'calendar-day';
                if (isOtherMonth) classes += ' other-month';
                if (isToday) classes += ' today';
                if (isSelected) classes += ' selected';

                html += `<div class="${classes}" data-date="${dateStr}">
                    <span class="day-number">${dayNum}</span>
                    <div class="day-events">
                        ${dayEvents.map(e => `<span class="day-event event-${e.category}" title="${e.title}"></span>`).join('')}
                    </div>
                </div>`;
            }

            document.getElementById('calendarDays').innerHTML = html;

            // Add click events
            document.querySelectorAll('.calendar-day').forEach(day => {
                day.addEventListener('click', function() {
                    const dateStr = this.dataset.date;
                    selectDate(new Date(dateStr));
                });
            });
        }

        // Select Date
        function selectDate(date) {
            selectedDate = date;

            // Update selected date display
            document.getElementById('selectedDay').textContent = date.getDate();
            document.getElementById('selectedWeekday').textContent = weekdays[date.getDay()];
            document.getElementById('selectedFull').textContent = `${months[date.getMonth()]} ${date.getFullYear()}`;

            // Update calendar if different month
            if (date.getMonth() !== currentDate.getMonth() || date.getFullYear() !== currentDate.getFullYear()) {
                currentDate = new Date(date);
            }

            renderCalendar();
        }

        // Navigation
        document.getElementById('prevMonth').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        document.getElementById('nextMonth').addEventListener('click', function() {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        document.getElementById('todayBtn').addEventListener('click', function() {
            currentDate = new Date();
            selectDate(new Date());
        });

        // Modal
        document.querySelectorAll('[data-modal-open]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const modalId = this.dataset.modalOpen;
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('show');
                    document.body.classList.add('modal-open');

                    // Set default date
                    const dateStr = selectedDate.toISOString().split('T')[0];
                    document.getElementById('eventStartDate').value = dateStr;
                    document.getElementById('eventEndDate').value = dateStr;

                    setTimeout(() => lucide.createIcons(), 50);
                }
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) {
                    modal.classList.remove('show');
                    document.body.classList.remove('modal-open');
                }
            });
        });

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('show');
                    document.body.classList.remove('modal-open');
                }
            });
        });

        // Event Submit
        document.getElementById('eventSubmit').addEventListener('click', function() {
            const title = document.getElementById('eventTitle').value;
            if (!title) {
                alert('Başlıq daxil edin!');
                return;
            }

            alert('Event əlavə edildi: ' + title);
            document.getElementById('eventModal').classList.remove('show');
            document.body.classList.remove('modal-open');
            document.getElementById('eventForm').reset();
        });

        // Initial render
        selectDate(new Date());
    </script>
@endpush
