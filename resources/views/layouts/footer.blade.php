<footer class="footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-clinic-medical fa-2x text-primary me-3"></i>
                    <h5 class="text-white mb-0">MediPlus</h5>
                </div>
                <p class="mb-3">Votre application de gestion et réservation pour pharmacies au Togo.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50 hover:text-white">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-white-50 hover:text-white">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-white-50 hover:text-white">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2 col-md-4">
                <h6 class="text-white mb-3">Navigation</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('welcome') }}" class="text-white-50 text-decoration-none hover:text-white">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('client.pharmacies.index') }}" class="text-white-50 text-decoration-none hover:text-white">Pharmacies</a></li>
                    <li class="mb-2"><a href="{{ route('client.medicaments.index') }}" class="text-white-50 text-decoration-none hover:text-white">Médicaments</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white mb-3">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover:text-white">Centre d'aide</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover:text-white">Contact</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none hover:text-white">FAQ</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white mb-3">Contact</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <a href="mailto:contact@mediplus.tg" class="text-white-50 text-decoration-none hover:text-white">contact@mediplus.tg</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <a href="tel:+22890000000" class="text-white-50 text-decoration-none hover:text-white">+228 90 00 00 00</a>
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                        <span class="text-white-50">Lomé, Togo</span>
                    </li>
                </ul>
            </div>
        </div>
        <hr class="my-4 border-gray-700">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-white-50 mb-0">&copy; {{ date('Y') }} MediPlus. Tous droits réservés.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#" class="text-white-50 text-decoration-none hover:text-white me-3">Politique de confidentialité</a>
                <a href="#" class="text-white-50 text-decoration-none hover:text-white">Conditions d'utilisation</a>
            </div>
        </div>
    </div>
</footer>
