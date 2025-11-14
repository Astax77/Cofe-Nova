<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product']) && isset($_POST['price'])) {
    $product = $_POST['product'];
    $price = floatval($_POST['price']);

    if (!isset($_SESSION['cart'][$product])) {
        $_SESSION['cart'][$product] = ['price' => $price, 'quantity' => 1];
    } else {
        $_SESSION['cart'][$product]['quantity']++;
    }

    // Redirect to avoid page reload issues
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <script src="scripts.js" defer></script>
    <form action="login.php" method="POST"></form>
    <form action="register.php" method="POST"></form>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Distribution de Café</title>
</head>
<script>
document.querySelectorAll('.add-to-cart').forEach((btn, index) => {
    btn.addEventListener('click', () => {
        btn.nextElementSibling.submit(); // submit the hidden form
    });
});
</script>


<body>
    <header>
        <h1>Bienvenue sur notre site de distribution de café</h1>
        <H1>CaféNova</H1>
    </header>

    <nav>
        <a href="#accueil">Accueil</a>
        <a href="#products">Nos Produits</a>
        <a href="#about">À propos</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
    </nav>

    <main>
        <section id="accueil">
            <h2>Accueil</h2>
            <section id="accueil" style="padding: 50px; background-image: url('https://images.unsplash.com/photo-1509042239860-f550ce710b93'); background-size: cover; background-position: center; color: white; font-family: 'Arial', sans-serif; text-shadow: 1px 1px 3px black;">
                <div style="background-color: rgba(0, 0, 0, 0.6); padding: 30px; border-radius: 10px; max-width: 700px; margin: auto;">
                  <h1 style="text-align: center; font-size: 36px;">☕ Bienvenue chez CaféNova Distribution</h1>
                  <p style="font-size: 18px; line-height: 1.8; text-align: center;">
                    Depuis 2025, nous livrons du café d’exception à travers tout le Maroc.  
                    Que vous soyez un particulier ou un professionnel, nous vous garantissons fraîcheur, rapidité et qualité.
                  </p>
                  <p style="text-align: center; margin-top: 20px;">
                    <a href="#services" style="background-color: #a0522d; padding: 12px 25px; color: white; text-decoration: none; border-radius: 5px;">Découvrir nos services</a>
                  </p>
                </div>
              </section>

                <H4>Commandez aujourd’hui et recevez un échantillon gratuit !</H4>
            
            <img src="صورة يوتيوب مصغّرة قهوة فيديو تعليمي.png" alt="Café" class="accueil-image" style="width: 100%; max-width: 600px; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); margin: 20px auto; display: block;">
        </section>

        <section id="products">
            <h2>Nos Produits</h2>
            <p>Découvrez notre gamme de cafés fraîchement torréfiés.</p>
            <div class="coffee-gallery">

                <div class="coffee-item">
                    <img src="Indulge in the rich flavors of our artisanal….jpeg" alt="Café Arabica">
                    <p>Arabica : Doux, parfumé, équilibré</p>
                    <p>Price:
                        <span style="color: green;">190.99 MAD</span>
                      </p>
                      

                    <div class="quantity-control"> 
                        <span class="quantity">0</span>
                        <button class="plus-btn">+</button>
                    </div>
          <button class="add-to-cart" 
        data-product="Arabica" 
        data-price="190.99"
        style="background-image: url('Ícone de carrinho de compras rápido _ Premium….jpeg'); 
               background-size: contain; background-repeat: no-repeat; color: white; background-color: green; 
               border: 2px solid black; padding: 20px; width: 50px; height: 50px; border-radius: 5px; cursor: pointer;">
</button>
<form method="POST" style="display: none;">
    <input type="hidden" name="product" value="Arabica">
    <input type="hidden" name="price" value="190.99">
</form>


                    </div>

                <div class="coffee-item">
                    <img src="Indulge in the rich flavors and aromas of Stash….jpeg" alt="Café Robusta">
                    <p>Robusta : Fort, amer, caféiné </p>
                    <p>Price:
                        <span style="color: green;">180.99 MAD</span>
                      </p>

                    <div class="quantity-control">
                        <span class="quantity">0</span>
                        <button class="plus-btn">+</button>
                    </div>

                    <button class="add-to-cart" style="background-image: url('Ícone de carrinho de compras rápido _ Premium….jpeg'); background-size: contain; background-repeat: no-repeat; color: white; background-color: green; border: 2px solid black; padding: 20px; width: 50px; height: 50px; border-radius: 5px; cursor: pointer;">
                        
                    </button>
                </div>

                <div class="coffee-item">
                    <img src="Indulge in the rich aroma of specialty Arabica….jpeg" alt="Café Liberica">
                    <p>Liberica : Arôme, fumé, rare</p>
                    <p>Price:
                        <span style="color: green;">170.99 MAD</span>
                      </p>

                    <div class="quantity-control">
                        <span class="quantity">0</span>
                        <button class="plus-btn">+</button>
                    </div>

                    <button class="add-to-cart" style="background-image: url('Ícone de carrinho de compras rápido _ Premium….jpeg'); background-size: contain; background-repeat: no-repeat; color: white; background-color: green; border: 2px solid black; padding: 20px; width: 50px; height: 50px; border-radius: 5px; cursor: pointer;">
                        
                    </button>
                </div>

                <div class="coffee-item">
                    <img src="We bring you the unusually tasteful beans of the… copy.jpeg" alt="Café Excelsa">
                    <p>Excelsa : Fruité, acide, complexe</p>
                    <p>Price:
                        <span style="color: green;">150.99 MAD</span>
                      </p>

                    <div class="quantity-control">
                        <span class="quantity">0</span>
                        <button class="plus-btn">+</button>
                    </div>

                    <button class="add-to-cart" style="background-image: url('Ícone de carrinho de compras rápido _ Premium….jpeg'); background-size: contain; background-repeat: no-repeat; color: white; background-color: green; border: 2px solid black; padding: 20px; width: 50px; height: 50px; border-radius: 5px; cursor: pointer;">
                        
                    </button>
                </div>

            </div>
        </section>

        <section id="equipment">
          <h2>Nos Equipment</h2>
          <p>Découvrez nos outils pour préparer la meilleure tasse de café.</p>
          <div class="caffe-gallery">

              <div class="equipment-item">
                  <img src="cafetera.jpeg" alt="Café Arabica">
                  <p>Cafetière a siphon</p>
                  <p>Price:
                      <span style="color: green;">199.99 MAD</span>
                    </p>
                    

                
                  <div class="caffe-gallery">
                    <img src="Découvrez les meilleures machines à café… (1).jpeg" alt="Café Arabica">
                    <p>Machine a café</p>
                    <p>Price:
                        <span style="color: green;">399.99 MAD</span>
                      </p>
            
                    <div class="caffe-gallery">
                      <img src="Ice drip coffee_ Comical way to use your extra….jpeg" alt="Café Arabica">
                      <p>Ice drip coffee</p>
                      <p>Price:
                          <span style="color: green;">99.99 MAD</span>
                        </p>
                        
    
                      </section>

        <section id="about">
            <h2></h2>
            <section id="apropos" style="padding: 50px; background-color: #fff8f2; font-family: 'Arial', sans-serif;">
                <div style="max-width: 700px; margin: auto;">
                  <h2 style="text-align: center; color: #6b3e26;">À propos de nous</h2>
                  <p style="font-size: 18px; line-height: 1.8; color: #333;">
                    Fondée en 2025 à Casablanca, CaféNova Distribution est née de la passion de deux amoureux du café.  
                    Notre mission est claire : offrir une expérience café unique grâce à une distribution rapide, responsable et personnalisée.
                  </p>
                  <p style="font-size: 18px; line-height: 1.8; color: #ff0000;">
                    Contact  us au  +212674891487   ou par email a : cafe.nouva@gmail.com </p>
                  <ul style="margin-top: 20px; list-style-type: '☕ '; padding-left: 20px; color: #444;">
                    <li>Produits sélectionnés chez les meilleurs producteurs</li>
                    <li>Livraison dans tout le Maroc</li>
                    <li>Engagement envers le commerce équitable</li>
                    <li>Accompagnement pour les professionnels</li>
                  </ul>
                </div>
              </section>
        </section>

        <section id="services">
            <h2></h2>
            <section id="services" style="padding: 40px; background-color: #f9f9f9; font-family: Arial, sans-serif;">
                <h2 style="text-align: center; color: #6b3e26;">Nos Services</h2>
                <ul style="list-style: none; padding: 0; max-width: 600px; margin: auto;">
                  <li style="margin-bottom: 15px; background-color: #fff8f2; padding: 15px; border-left: 5px solid #a0522d;">
                    ☕ Livraison express de café en grains et moulu
                  </li>
                  <li style="margin-bottom: 15px; background-color: #fff8f2; padding: 15px; border-left: 5px solid #a0522d;">
                    📦 Abonnement mensuel pour professionnels
                  </li>
                  <li style="margin-bottom: 15px; background-color: #fff8f2; padding: 15px; border-left: 5px solid #a0522d;">
                    🍃 Sélection de cafés bio & équitables
                  </li>
                  <li style="margin-bottom: 15px; background-color: #fff8f2; padding: 15px; border-left: 5px solid #a0522d;">
                    🔧 Conseils & installation de machines à café
                  </li>
                </ul>
              </section>
            <p>Nous offrons des services de livraison rapide et des abonnements personnalisés pour les amateurs de café.</p>
        </section>

        <section>
          <h2>Contactez-nous</h2>
          <form action="contact.php" method="post">
            <label>Nom:</label><br>
            <input type="text" name="nom" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc;"><br>
        
            <label>Email:</label><br>
            <input type="email" name="email" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc;"><br>
        
            <label>Message:</label><br>
            <textarea name="message" rows="5" style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc;"></textarea><br>
        
            <button type="submit" style="background-color: #6b3e26; color: white; padding: 10px 20px; border: none; border-radius: 5px;">
              Envoyer
            </button>
          </form>
        </section>
        
        <p>
          Pour toute question, veuillez nous écrire à 
          <a href="mailto:contact@cafedistribution.com">contact@cafedistribution.com</a>.
        </p>
    </main>

    <footer>
        <p>&copy; 2025 Distribution de Café. Tous droits réservés.</p>
    </footer>
<div id="cart-modal" style="display:none; position: fixed; top:10%; right:10%; width: 300px; background: white; border: 2px solid #6f4e37; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.3); padding: 20px; z-index: 1000;">
    <h3>Votre panier</h3>
    <ul id="cart-items" style="list-style:none; padding-left:0; max-height: 300px; overflow-y: auto;"></ul>
    <a href="login.php" 
    style="display: inline-block; background-color: rgb(153, 74, 0); color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px;">
    Passer à la caisse
 </a>
    <button id="close-cart" style="margin-top:10px; background: transparent; border:none; color: #ff0000; cursor:pointer;">Fermer</button>
  </div>
</body>
</html>