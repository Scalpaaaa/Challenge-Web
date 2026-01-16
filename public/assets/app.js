document.addEventListener("alpine:init", () => {
  // --- 0. TITRE DYNAMIQUE (Page Accueil) ---
  Alpine.data("dynamicTitle", () => ({
    sports: ["Tennis", "Ping Pong", "Padel", "Badminton", "Football"],
    currentIndex: 0,

    init() {
      // Changer de sport toutes les 10 secondes avec défilement vertical en boucle
      setInterval(() => {
        // Avance d'un index et revient au début grâce au modulo
        this.currentIndex = (this.currentIndex + 1) % this.sports.length;
      }, 10000);
    },
  }));

  // --- 1. BARRE DE RECHERCHE ACCUEIL (Avec Dropdowns) ---
  Alpine.data("homeSearch", () => ({
    sport: "Tennis",
    date: new Date().toISOString().slice(0, 10), // Date d'aujourd'hui par défaut
    time: "10:00",
    location: "",

    // Gestion des menus déroulants
    openMenu: null, // 'sport', 'date', 'time' ou null

    toggle(menu) {
      this.openMenu = this.openMenu === menu ? null : menu;
    },
    close() {
      this.openMenu = null;
    },

    // Listes de choix
    sportsList: ["Tennis", "Padel", "Badminton", "Ping Pong", "Football"],
    timeSlots: [
      "06:00",
      "06:30",
      "07:00",
      "07:30",
      "08:00",
      "08:30",
      "09:00",
      "09:30",
      "10:00",
      "10:30",
      "11:00",
      "11:30",
      "12:00",
      "12:30",
      "13:00",
      "13:30",
      "14:00",
      "14:30",
      "15:00",
      "15:30",
      "16:00",
      "16:30",
      "17:00",
      "17:30",
      "18:00",
      "18:30",
      "19:00",
      "19:30",
      "20:00",
      "20:30",
      "21:00",
      "21:30",
      "22:00",
      "22:30",
      "23:00",
      "23:30",
    ],

    // Actions
    selectSport(s) {
      this.sport = s;
      this.close();
    },
    selectTime(t) {
      this.time = t;
      this.close();
    },

    // Soumission du formulaire
    submitSearch() {
      const params = new URLSearchParams();
      if (this.location) params.append("city", this.location);
      params.append("sport", this.sport);
      params.append("date", this.date);
      params.append("time", this.time);
      window.location.href = "/search?" + params.toString();
    },

    // Mise à jour de la recherche depuis la page résultats (avec date)
    updateSearch() {
      const params = new URLSearchParams();
      if (this.location) params.append("city", this.location);
      params.append("sport", this.sport);
      if (this.date) params.append("date", this.date);
      params.append("time", this.time);
      window.location.href = "/search?" + params.toString();
    },

    // Petit helper pour formater la date joliment (ex: "16/04")
    get formattedDate() {
      if (!this.date) return "Choisir une date";
      const d = new Date(this.date);
      return d.toLocaleDateString("fr-FR", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
      });
    },
  }));

  // --- 2. CARROUSEL DES SPORTS (Page Recherche) ---
  Alpine.data("sportCarousel", () => ({
    activeSport: "Tennis",
    sports: [
      {
        name: "Tennis",
        img: "/assets/img/generated-image (1)-Photoroom.png",
        bg: "purple",
      },
      {
        name: "Ping Pong",
        img: "/assets/img/generated-image (2)-Photoroom.png",
        bg: "gray",
      },
      {
        name: "Padel",
        img: "/assets/img/generated-image (3)-Photoroom.png",
        bg: "gray",
      },
      {
        name: "Badminton",
        img: "/assets/img/generated-image (4)-Photoroom.png",
        bg: "yellow",
      },
      {
        name: "Football",
        img: "/assets/img/generated-image (6)-Photoroom.png",
        bg: "gray",
      },
    ],
    startIndex: 0,
    itemsPerPage: 4, // Nombre d'icones visibles

    init() {
      // Récupérer le sport depuis l'URL si disponible
      const urlParams = new URLSearchParams(window.location.search);
      const sportFromUrl = urlParams.get('sport');
      if (sportFromUrl) {
        this.activeSport = sportFromUrl;
      }
    },

    // Navigation
    next() {
      if (this.startIndex + this.itemsPerPage < this.sports.length) {
        this.startIndex++;
      }
    },
    prev() {
      if (this.startIndex > 0) {
        this.startIndex--;
      }
    },
    select(sportName) {
      this.activeSport = sportName;
      
      // Récupérer les paramètres de recherche actuels depuis l'URL
      const urlParams = new URLSearchParams(window.location.search);
      const city = urlParams.get('city') || '';
      const date = urlParams.get('date') || new Date().toISOString().slice(0, 10);
      const time = urlParams.get('time') || '10:00';
      
      // Construire la nouvelle URL avec le sport sélectionné
      const newParams = new URLSearchParams();
      if (city) newParams.append('city', city);
      newParams.append('sport', sportName);
      newParams.append('date', date);
      newParams.append('time', time);
      
      // Rediriger vers la page de recherche avec le nouveau sport
      window.location.href = '/search?' + newParams.toString();
    },

    // Vérifie si un sport doit être affiché
    isVisible(index) {
      return (
        index >= this.startIndex && index < this.startIndex + this.itemsPerPage
      );
    },

    // Vérifie si on peut aller à gauche
    canGoPrev() {
      return this.startIndex > 0;
    },

    // Vérifie si on peut aller à droite
    canGoNext() {
      return this.startIndex + this.itemsPerPage < this.sports.length;
    },
  }));

  // --- 3. FORMULAIRE D'AUTHENTIFICATION ---
  Alpine.data("authForm", () => ({
    isLoginMode: false,
    firstname: "",
    lastname: "",
    email: "",
    password: "",
    phone: "",
    isPartner: false,

    toggleMode() {
      this.isLoginMode = !this.isLoginMode;
      // Mettre à jour la classe du body
      document.body.classList.toggle("mode-login", this.isLoginMode);
    },

    init() {
      // Initialiser l'état du body au chargement
      document.body.classList.toggle("mode-login", this.isLoginMode);
    },

    async submitForm() {
      const form = event.target;
      const formData = new FormData(form);
      
      // Désactiver le bouton pendant le traitement
      const submitButton = form.querySelector('.btn-register-yellow');
      let originalText = '';
      if (submitButton) {
        originalText = submitButton.textContent;
        submitButton.disabled = true;
        submitButton.textContent = 'Traitement...';
      }

      try {
        const url = this.isLoginMode ? '/login' : '/register';
        
        const response = await fetch(url, {
          method: 'POST',
          body: formData
        });

        const result = await response.json();

        if (result.success) {
          // Rediriger vers la page d'accueil
          window.location.href = result.redirect || '/';
        } else {
          alert(result.message || 'Erreur lors de la soumission');
          if (submitButton && originalText) {
            submitButton.disabled = false;
            submitButton.textContent = originalText;
          }
        }
      } catch (error) {
        console.error('Erreur:', error);
        alert('Une erreur est survenue. Veuillez réessayer.');
        if (submitButton && originalText) {
          submitButton.disabled = false;
          submitButton.textContent = originalText;
        }
      }
    },

    get titleText() {
      return this.isLoginMode ? "Connectez-vous !" : "Inscrivez vous !";
    },
    get btnText() {
      return this.isLoginMode ? "Se connecter" : "Enregistrer";
    },
    get linkText() {
      return this.isLoginMode
        ? "Je n'ai pas de compte, m'inscrire"
        : "Me connecter";
    },
  }));

  Alpine.data("tabs", (defaultTab = "upcoming") => ({
    activeTab: defaultTab,
    isActive(tab) {
      return this.activeTab === tab;
    },
    setTab(tab) {
      this.activeTab = tab;
    },
  }));

  Alpine.data("calendar", () => ({
    selectedDay: "13",
    selectDay(day) {
      this.selectedDay = day;
    },
    isSelected(day) {
      return this.selectedDay === day;
    },
  }));

  // --- 4. FILTRES (Page Recherche) ---
  Alpine.data("filters", () => ({
    selectedFilters: [],
    toggleFilter(filter) {
      const index = this.selectedFilters.indexOf(filter);
      if (index > -1) {
        this.selectedFilters.splice(index, 1);
      } else {
        this.selectedFilters.push(filter);
      }
    },
    isActive(filter) {
      return this.selectedFilters.includes(filter);
    },
  }));

  // --- 5. ONGLETS GENERIQUES ---
  Alpine.data("tabsGeneric", (defaultTab = "tab1") => ({
    activeTab: defaultTab,
    setTab(tab) {
      this.activeTab = tab;
    },
    isActive(tab) {
      return this.activeTab === tab;
    },
  }));
});
