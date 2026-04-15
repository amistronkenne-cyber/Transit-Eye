<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center p-4" 
         style="background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; font-family: sans-serif;">
        
        <div class="w-full sm:max-w-md">
            <div class="flex justify-center mb-6 text-center">
                <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" style="height: 70px; background: white; padding: 10px; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
            </div>

            <div style="background-color: #ffffff !important; border-radius: 20px; padding: 40px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5); border: 1px solid #e2e8f0;">
                
                <div class="text-center mb-8">
                    <h2 style="color: #1e293b; font-size: 24px; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">Bienvenue</h2>
                    <p style="color: #64748b; font-size: 14px;">Connectez-vous à Transit-Eye</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-5">
                        <label style="display: block; color: #334155; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">Adresse Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                               style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="admin@transit.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-5">
                        <label style="display: block; color: #334155; font-size: 12px; font-weight: 700; text-transform: uppercase; margin-bottom: 8px;">Mot de passe</label>
                        <input id="password" type="password" name="password" required 
                               style="width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                        <label style="font-size: 14px; color: #475569; cursor: pointer;">
                            <input type="checkbox" name="remember" style="margin-right: 5px;"> Se souvenir
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="font-size: 13px; color: #2563eb; text-decoration: none; font-weight: 600;">Oublié ?</a>
                        @endif
                    </div>

                    <button type="submit" 
                            style="width: 100%; background-color: #2563eb; color: white; font-weight: 800; padding: 15px; border: none; border-radius: 12px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.4);">
                        Se Connecter
                    </button>
                </form>

                <div class="mt-8 text-center" style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                    <p style="font-size: 14px; color: #64748b;">
                        Nouveau ? <a href="{{ route('register') }}" style="color: #2563eb; font-weight: 700; text-decoration: none;">Créer un compte</a>
                    </p>
                </div>
            </div>
            
            <p style="text-align: center; margin-top: 30px; color: #94a3b8; font-size: 11px;">
                &copy; {{ date('Y') }} Transit-Eye Logistics. Tous droits réservés.
            </p>
        </div>
    </div>
</x-guest-layout>