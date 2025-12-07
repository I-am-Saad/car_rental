// js/main.js
document.addEventListener('DOMContentLoaded', () => {
  // handle booking form in car_view.php
  const bookingForm = document.getElementById('booking-form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', async e => {
      e.preventDefault();
      const data = new FormData(bookingForm);
      const resp = await fetch('/car_rental/submit_booking.php', { method:'POST', body: data});
      const json = await resp.json();
      const msg = document.getElementById('booking-msg');
      if (json.success) {
        msg.textContent = 'Request sent. Await admin approval.';
        bookingForm.reset();
      } else {
        msg.textContent = json.error || 'Error';
      }
    });
  }

  // simple calendar load if .calendar exists
  const calRoot = document.getElementById('calendar-root');
  if (calRoot) {
    const view = 'month'; // month/week/day toggle could be added
    fetch('/car_rental/bookings_json.php')
      .then(r => r.json())
      .then(data => renderMonthCalendar(calRoot, data));
  }

  function renderMonthCalendar(root, bookings) {
    // show current month grid with bookings per date
    const now = new Date();
    const year = now.getFullYear(), month = now.getMonth();
    const first = new Date(year, month, 1);
    const startDay = first.getDay(); // 0 Sun
    const daysInMonth = new Date(year, month+1, 0).getDate();
    const grid = document.createElement('div'); grid.className='calendar-grid';
    // create 42 boxes (6 weeks)
    let day = 1;
    for (let i=0;i<42;i++) {
      const box = document.createElement('div'); box.className='day-box card';
      if (i >= startDay && day <= daysInMonth) {
        const d = new Date(year, month, day);
        const key = d.toISOString().slice(0,10);
        box.innerHTML = `<strong>${day}</strong>`;
        // add bookings on that date
        bookings.forEach(b => {
          if (b.start.slice(0,10) === key || b.end.slice(0,10) === key || (b.start < key && b.end > key)) {
            const span = document.createElement('span');
            span.className = 'booking-pill ' + (b.status==='approved'? 'status-approved' : (b.status==='pending'? 'status-pending':'status-cancelled'));
            span.textContent = `${b.car_name} (${b.status})`;
            box.appendChild(span);
          }
        });
        day++;
      }
      grid.appendChild(box);
    }
    root.appendChild(grid);
  }
});
