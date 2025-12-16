-- Insert categories (8 different categories)
INSERT INTO Category (name) VALUES
('technology'),
('gaming'),
('sports'),
('music'),
('art'),
('food'),
('travel'),
('news');

-- Insert users (5 different users)
INSERT INTO User (name, password) VALUES
('alice_tech', 'password123'),
('bob_gamer', 'securepass456'),
('charlie_sport', 'mypass789'),
('diana_music', 'pass2024'),
('emma_travel', 'travelpass');

-- Insert posts (2 posts per category = 16 posts total)
-- Category 1: Technologie
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/tech-1.jpg', 'Les nouvelles IA révolutionnent le monde du développement !', 15, 2, 1, 1),
('Images/tech-2.jpg', 'Comparatif des meilleurs smartphones 2024', 23, 1, 1, 2);

-- Category 2: Gaming
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/gaming-1.jpg', 'Mon setup gaming ultime pour 2024 !', 45, 3, 2, 2),
('Images/gaming-2.jpg', 'Les meilleurs jeux indépendants de l''année', 32, 5, 2, 5);

-- Category 3: Sports
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/sports-1.jpg', 'Ma routine d''entraînement pour le marathon', 28, 2, 3, 3),
('Images/sports-2.jpg', 'Les meilleurs moments de la Coupe du Monde', 67, 8, 3, 1);

-- Category 4: Musique
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/music-1.jpg', 'Découverte : les nouveaux talents de la scène française', 19, 1, 4, 4),
('Images/music-2.jpg', 'Mon top 10 des albums de l''année', 41, 4, 4, 5);

-- Category 5: Art
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/art-1.jpg', 'Exposition street art à Paris : mes coups de cœur', 34, 2, 5, 1),
('Images/art-2.jpg', 'Tutoriel : débuter en peinture acrylique', 22, 1, 5, 4);

-- Category 6: Nourriture
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/food-1.jpg', 'Recette facile : tarte aux pommes maison', 56, 3, 6, 3),
('Images/food-2.jpg', 'Les meilleurs restaurants végétariens de ma ville', 38, 6, 6, 5);

-- Category 7: Voyage
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/travel-1.jpg', 'Mon road trip en Islande : itinéraire complet', 89, 2, 7, 5),
('Images/travel-2.jpg', 'Conseils pour voyager avec un petit budget', 72, 5, 7, 2);

-- Category 8: Infos
INSERT INTO Post (imgSrc, content, numberLike, numberDislike, categoryID, userID) VALUES
('Images/news-1.jpg', 'Les dernières actualités tech de la semaine', 44, 7, 8, 1),
('Images/news-2.jpg', 'Analyse : l''impact du changement climatique', 61, 12, 8, 3);