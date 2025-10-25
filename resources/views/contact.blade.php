# resources/views/contact.blade.php

@extends('layouts.app')
@section('content')
<style>
    .contact-container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
    .contact-header { text-align: center; margin-bottom: 40px; }
    .contact-header h1 { font-size: 36px; font-weight: bold; color: #2d3748; margin-bottom: 10px; }
    .contact-header p { color: #718096; font-size: 16px; }
    .contact-form { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .form-group { margin-bottom: 25px; }
    .form-group label { display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px; }
    .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: inherit; }
    .form-group textarea { resize: vertical; min-height: 150px; }
    .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #667eea; }
    .success-message { background: #c6f6d5; border-left: 4px solid #38a169; color: #22543d; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    .error-message { background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    .btn-submit { width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 14px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer; transition: transform 0.3s; }
    .btn-submit:hover { transform: scale(1.02); }
</style>

<div class="contact-container">
    <div class="contact-header">
        <h1>📧 Contáctanos</h1>
        <p>Tenemos un equipo listo para ayudarte con cualquier pregunta</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            ✓ {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
        @csrf

        <div class="form-group">
            <label for="name">Nombre Completo *</label>
            <input type="text" id="name" name="name" value="{{ auth()->user()->name ?? '' }}" placeholder="Tu nombre completo" required>
            @error('name')
                <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Correo Electrónico *</label>
            <input type="email" id="email" name="email" value="{{ auth()->user()->email ?? '' }}" placeholder="tu@email.com" required>
            @error('email')
                <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="subject">Asunto *</label>
            <input type="text" id="subject" name="subject" placeholder="¿En qué podemos ayudarte?" required>
            @error('subject')
                <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="message">Mensaje *</label>
            <textarea id="message" name="message" placeholder="Cuéntanos tu mensaje..." required></textarea>
            @error('message')
                <span style="color: #dc2626; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-submit">Enviar Mensaje 🚀</button>
    </form>
</div>

@endsection

