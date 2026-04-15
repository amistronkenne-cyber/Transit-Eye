<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center p-4" 
         style="background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1578575437130-527eed3abbec?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; font-family: sans-serif;">
        
        <div class="w-full sm:max-w-md">
            <div class="flex justify-center mb-6 text-center">
                <img src="{{ asset('adminlte/dist/img/transit-eye-logo.png') }}" style="height: 60px; background: white; padding: 8px; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.3);">
            </div>

            <div style="background-color: #ffffff !important; border-radius: 20px; padding: 35px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5); border: 1px solid #e2e8f0;">
                
                <div class="text-center mb-6">
                    <h2 style="color: #1e293b; font-size: 22px; font-weight: 800; margin-bottom: 5px; text-transform: uppercase;">Inscription Agent</h2>
                    <p style="color: #64748b; font-size: 13px;">Rejoignez l'équipe Transit-Eye Logistics</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">
                        <label style="display: block; color: #334155; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">Nom Complet</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="Ex: Souffo Kenne">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="mb-4">
                        <label style="display: block; color: #334155; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">Email Professionnel</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="votre@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div class="mb-4">
                        <label style="display: block; color: #334155; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">Mot de passe</label>
                        <input id="password" type="password" name="password" required 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div class="mb-6">
                        <label style="display: block; color: #334155; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-bottom: 5px;">Confirmer le mot de passe</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required 
                               style="width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 10px; background-color: #f8fafc; color: #1e293b;"
                               placeholder="••••••••">
                    </div>

                    <button type="submit" 
                            style="width: 100%; background-color: #10b981; color: white; font-weight: 800; padding: 12px; border: none; border-radius: 10px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);">
                        S'inscrire
                    </button>
                </form>

                <div class="mt-6 text-center" style="margin-top: 20px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                    <p style="font-size: 13px; color: #64748b;">
                        Déjà un compte ? <a href="{{ route('login') }}" style="color: #2563eb; font-weight: 700; text-decoration: none;">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>