CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('visiteur', 'editeur', 'administrateur') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom_categorie VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description_courte VARCHAR(500) NOT NULL,
    contenu_integral TEXT NOT NULL,
    categorie_id INT NOT NULL,
    auteur_id INT NOT NULL,
    date_publication DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (auteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

INSERT INTO utilisateurs(nom, prenom, login, mot_de_passe, role) VALUES
    ('Thiang', 'Mbaye', 'thiang', 'qwertyui', 'administrateur'),
    ('Diagne', 'Ibra', 'pousso', 'qwertyui', 'editeur'),
    ('Mamadou', 'Dia', 'dia', 'qwertyui', 'editeur'),
    ('Omar', 'Ndour', 'diouf', 'qwertyui', 'visiteur');

INSERT INTO categories(nom_categorie) VALUES 
    ('Technologie'),
    ('Sport'),
    ('Politique'),
    ('Education'),
    ('Culture');

INSERT INTO articles (titre, description_courte, contenu_integral, categorie_id, auteur_id) VALUES
    (
        'Les avancées de l''IA en 2026', 
        'Découvrez les dernières innovations en intelligence artificielle cette année', 
        'L''intelligence artificielle continue de révolutionner notre quotidien. Cette année, les modèles de langage sont devenus capables de raisonnement contextuel avancé, tandis que la vision par ordinateur atteint une précision de 99.9% dans la reconnaissance d''images. Les entreprises du CAC 40 investissent massivement dans ces technologies...', 
        1,  -- Technologie
        1 
    ),
    
    (
        'Football : le nouveau phénomène français', 
        'Portrait du jeune prodige qui affole l''Europe', 
        'À seulement 19 ans, ce milieu de terrain formé à Lyon impressionne par sa vision du jeu et sa technique. Déjà comparé à Zidane, il a inscrit 12 buts et délivré 15 passes décisives cette saison. Le Real Madrid et Manchester City seraient prêts à offrir plus de 100 millions d''euros pour le recruter...', 
        2,  -- Sport
        2  
    ),
    
    (
        'Réforme des retraites : le nouveau compromis', 
        'Le gouvernement présente sa version finale après 6 mois de concertation', 
        'Après des mois de tensions et de négociations, l''exécutif a dévoilé la version finale de la réforme. L''âge légal de départ sera fixé à 64 ans, mais avec des carrières longues et des conditions de pénibilité revues. Les syndicats restent divisés sur le texte...', 
        3,  -- Politique
        3  
    ),
    
    (
        'Les écoles qui innovent : la méthode Montessori 2.0', 
        'Comment le numérique transforme la pédagogie alternative', 
        'Dans un collège expérimental de Lyon, les élèves apprennent avec des tablettes et des IA éducatives tout en conservant les principes Montessori : autonomie, bienveillance et apprentissage par l''expérience. Les résultats sont prometteurs avec 95% de réussite au brevet...', 
        4,  -- Education
        1 
    ),
    
    (
        'La nouvelle exposition du Louvre fait sensation', 
        'Plus de 10 000 visiteurs par jour pour l''exposition immersive', 
        'Le Louvre a inauguré sa première exposition entièrement immersive dédiée à la Renaissance italienne. Grâce à la réalité virtuelle, les visiteurs peuvent littéralement entrer dans les tableaux de Léonard de Vinci. Une expérience unique qui attire un public jeune et diversifié...', 
        5,  -- Culture
        2 
    ),
    
    (
        'Cybersécurité : attention à cette nouvelle arnaque', 
        'Les hackers utilisent désormais l''IA pour imiter vos proches', 
        'Une nouvelle vague d''attaques par hameçonnage utilise l''intelligence artificielle pour cloner la voix de vos proches. Les victimes reçoivent des appels paniqués soi-disant de membres de leur famille demandant de l''argent. La gendarmerie lance une campagne de sensibilisation...', 
        1,  -- Technologie
        3  
    ),
    
    (
        'JO 2026 : la France en feu', 
        'L''équipe de France déjà qualifiée pour les quarts après 3 victoires', 
        'Les Bleus impressionnent dans ce tournoi olympique avec un jeu spectaculaire. Avec 8 buts marqués et aucun encaissé, ils sont les grands favoris pour la médaille d''or. Le prochain match contre le Brésil s''annonce électrique...', 
        2,  -- Sport
        1 
    ),
    
    (
        'Élections législatives : la campagne s''emballe', 
        'Les derniers sondages donnent un avantage serré au centre', 
        'À une semaine du premier tour, les candidats multiplient les meetings. L''abstention pourrait atteindre des records historiques, malgré des enjeux cruciaux pour l''avenir du pays. Le débat de jeudi sera déterminant...', 
        3,  -- Politique
        2 
    ),
    
    (
        'Parler en public : les astuces des pros', 
        'Formation express pour vaincre sa timidité à l''oral', 
        'La peur de parler en public touche 75% de la population. Pourtant, des techniques simples permettent de la surmonter : respiration, préparation, visualisation positive. Voici les conseils des coachs en communication pour briller à l''oral...', 
        4,  -- Education
        3 
    ),
    
    (
        'Le nouveau roman de l''auteur français cartonne', 
        'Déjà 200 000 exemplaires vendus en une semaine', 
        'Le dernier livre de l''écrivain star explore les relations humaines à l''ère du numérique. Acclamé par la critique, il devrait remporter plusieurs prix littéraires cette année. Une adaptation au cinéma est déjà en préparation...', 
        5,  -- Culture
        1 
    );