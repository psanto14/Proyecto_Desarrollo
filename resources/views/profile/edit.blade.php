# resources/views/profile/edit.blade.php

@extends('layouts.app')
@section('content')
<div style="max-width: 1000px; margin: 0 auto; padding: 40px 20px;">
    <h1 style="font-size: 32px; font-weight: bold; color: #2d3748; margin-bottom: 10px;">👤 Mi Perfil</h1>
    <p style="color: #718096; margin-bottom: 30px;">Administra tu información personal</p>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- INFORMACIÓN DEL USUARIO -->
        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h2 style="font-size: 20px; font-weight: bold; color: #2d3748; margin-bottom: 20px;">Información Personal</h2>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Nombre Completo</label>
                    <input type="text" name="name" value="{{ auth()->user()->name }}" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ auth()->user()->email }}" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                </div>

                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                    ✓ Guardar Cambios
                </button>
            </form>
        </div>

        <!-- CAMBIAR CONTRASEÑA -->
        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h2 style="font-size: 20px; font-weight: bold; color: #2d3748; margin-bottom: 20px;">Cambiar Contraseña</h2>

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Contraseña Actual</label>
                    <input type="password" name="current_password" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Nueva Contraseña</label>
                    <input type="password" name="password" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: bold; color: #2d3748; margin-bottom: 8px;">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" style="width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px;">
                </div>

                <button type="submit" style="width: 100%; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
                    🔐 Cambiar Contraseña
                </button>
            </form>
        </div>
    </div>

    <!-- ELIMINAR CUENTA -->
    <div style="background: #fee2e2; padding: 30px; border-radius: 12px; margin-top: 30px;">
        <h2 style="font-size: 20px; font-weight: bold; color: #991b1b; margin-bottom: 15px;">⚠️ Zona de Peligro</h2>
        <p style="color: #991b1b; margin-bottom: 20px;">Una vez que elimines tu cuenta, no hay vuelta atrás. Por favor, ten cuidado.</p>

        <form action="{{ route('profile.destroy') }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <input type="password" name="password" placeholder="Confirma tu contraseña" style="padding: 10px; border: 2px solid #dc2626; border-radius: 6px; width: 100%; margin-bottom: 15px;">
            <button type="submit" style="background: #dc2626; color: white; padding: 10px 20px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;" onclick="return confirm('¿Estás seguro? Esta acción es irreversible.')">
                🗑️ Eliminar Mi Cuenta
            </button>
        </form>
    </div>
</div>
@endsection



