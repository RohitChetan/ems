@extends('layouts.app')
@section('title','Employee Attendance')

@section('content')
<h1 class="mb-3">📷 Employee Attendance</h1>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div>   @endif

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label">Employee</label>
          <select id="employee_id" class="form-select">
            <option value="">Select employee</option>
            @foreach($employees as $e)
              <option value="{{ $e->id }}">{{ $e->emp_code }} — {{ $e->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="text-center">
          <video id="video" width="360" height="270" autoplay class="border rounded"></video>
          <canvas id="canvas" width="360" height="270" class="d-none"></canvas>
        </div>

        <div class="row mt-3 g-2">
          <div class="col-6 d-grid">
            <button class="btn btn-success" id="btnCheckIn">Check-in</button>
          </div>
          <div class="col-6 d-grid">
            <button class="btn btn-warning" id="btnCheckOut">Check-out</button>
          </div>
        </div>

        <div class="row mt-3 g-2">
          <div class="col-md-6">
            <label class="form-label">Current Time</label>
            <input type="text" class="form-control" id="currentTime" readonly>
          </div>
          <div class="col-md-6">
            <label class="form-label">Location (Lat,Lng)</label>
            <input type="text" class="form-control" id="location" readonly>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<form id="formHidden" class="d-none" method="POST">
  @csrf
  <input type="hidden" name="employee_id" id="f_employee_id">
  <input type="hidden" name="photo_data" id="f_photo">
  <input type="hidden" name="lat" id="f_lat">
  <input type="hidden" name="lng" id="f_lng">
</form>
@endsection

@push('scripts')
<script>
  // Clock
  function tick(){
    document.getElementById('currentTime').value = new Date().toLocaleString();
  }
  setInterval(tick, 1000); tick();

  // Geolocation
  function setLocation(lat,lng){
    document.getElementById('location').value = lat && lng ? `${lat.toFixed(6)}, ${lng.toFixed(6)}` : '';
    document.getElementById('f_lat').value = lat || '';
    document.getElementById('f_lng').value = lng || '';
  }
  if(navigator.geolocation){
    navigator.geolocation.getCurrentPosition(
      pos => setLocation(pos.coords.latitude, pos.coords.longitude),
      err => console.warn('Geo error', err),
      { enableHighAccuracy:true, maximumAge:10000, timeout:8000 }
    );
  }

  // Camera
  const video = document.getElementById('video');
  const canvas = document.getElementById('canvas');
  navigator.mediaDevices.getUserMedia({ video:true, audio:false })
    .then(stream => video.srcObject = stream)
    .catch(() => alert('Camera permission required.'));

  function snap(){
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    return canvas.toDataURL('image/png'); // base64
  }

  function postTo(url){
    const empId = document.getElementById('employee_id').value;
    if(!empId){ alert('Select employee first.'); return; }
    const photo = snap();

    const form = document.getElementById('formHidden');
    form.action = url;
    document.getElementById('f_employee_id').value = empId;
    document.getElementById('f_photo').value = photo;
    form.submit();
  }

  document.getElementById('btnCheckIn').addEventListener('click', e => {
    e.preventDefault();
    postTo(`{{ route('attendance.checkin') }}`);
  });

  document.getElementById('btnCheckOut').addEventListener('click', e => {
    e.preventDefault();
    postTo(`{{ route('attendance.checkout') }}`);
  });
</script>
@endpush
