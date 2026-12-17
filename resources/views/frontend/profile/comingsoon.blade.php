@extends('frontend.layouts.master')

@section('title', __('home'))

@section('content')
<div class="row">
    <div class="col-2">
        @include('frontend.profile.new-sidebar')
    </div>
    <div class="col-10">
        <div class="comingsoon-wrapper">
            <div class="comingsoon-container">
                <h1>COMING SOON</h1>
                <h3>We are working hard to bring you something awesome!</h3>
                <div class="loader">
                <span></span>
                <span></span>
                <span></span>
                </div>
            </div>
            </div>
    </div>
</div>

@endsection

@push('css')
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap');

/* Centering wrapper (no background now) */
.comingsoon-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: transparent;
  font-family: 'Poppins', sans-serif;
  color: #fff;
}

/* Animated blue background only on the box */
.comingsoon-container {
  position: relative;
  text-align: center;
  padding: 60px 40px;
  border-radius: 24px;
  max-width: 460px;
  width: 90%;
  background: linear-gradient(-45deg, #0d47a1, #0d6efd, #1e88e5, #42a5f5);
  background-size: 400% 400%;
  animation: gradientBG 10s ease infinite, fadeInUp 1.2s ease forwards, floaty 6s ease-in-out infinite;
  box-shadow: 0 20px 50px rgba(0, 0, 80, 0.4);
  opacity: 0;
  transform: scale(0.9);
}

/* Gradient animation */
@keyframes gradientBG {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

/* Entry + floating motion */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(40px) scale(0.9); }
  100% { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes floaty {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}

/* Title animation */
.comingsoon-container h1 {
  font-size: 4rem;
  margin-bottom: 20px;
  letter-spacing: 12px;
  animation: textFade 5s infinite alternate;
}

@keyframes textFade {
  0% { color: #e3f2fd; }
  50% { color: #bbdefb; text-shadow: 0 0 12px rgba(187, 222, 251, 0.8); }
  100% { color: #90caf9; }
}

/* Subtitle */
.comingsoon-container h3 {
  font-weight: 400;
  font-size: 1.2rem;
  margin-bottom: 40px;
  color: #eaf4ff;
  letter-spacing: 1.4px;
}

/* Loader */
.loader {
  display: flex;
  justify-content: center;
  gap: 20px;
}
.loader span {
  width: 18px;
  height: 18px;
  background-color: #e3f2fd;
  border-radius: 50%;
  animation: bounce 1.4s infinite ease-in-out both, glow 2s infinite ease-in-out;
  box-shadow: 0 4px 8px rgba(255, 255, 255, 0.5);
}
.loader span:nth-child(1) { animation-delay: 0s, 0s; }
.loader span:nth-child(2) { animation-delay: 0.2s, 0.2s; }
.loader span:nth-child(3) { animation-delay: 0.4s, 0.4s; }

@keyframes bounce {
  0%, 80%, 100% { transform: scale(0); opacity: 0.3; }
  40% { transform: scale(1); opacity: 1; }
}
@keyframes glow {
  0%, 100% { box-shadow: 0 0 8px rgba(255,255,255,0.4); }
  50% { box-shadow: 0 0 16px rgba(255,255,255,0.8); }
}

/* Responsive */
@media (max-width: 480px) {
  .comingsoon-container h1 {
    font-size: 3rem;
    letter-spacing: 8px;
  }
  .comingsoon-container {
    padding: 40px 20px;
  }
}
</style>
@endpush
