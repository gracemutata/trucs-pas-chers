<?php 

session_start();

if (! isset($_SESSION['user'])){
    header('Location: login.php');
    exit();

}

require 'models/produits-data.php'; 

$success = false;

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nom = $_POST["nom"];
    $prix = $_POST["prix"];
    $devise = $_POST["devise"];
    $etudiant_id = $_POST["etudiant_id"];

    $image_name = $_FILES["image"]["name"];
    $image_tmp_name = $_FILES["image"]["tmp_name"];

    //deplacer dans uplod
    move_uploaded_file($image_tmp_name, "uploads/" .$image_name);

    $produitModel->create($etudiant_id, $nom, $prix, $devise, $image_name);
    $success = true;

}

$page = "create.php";
$title ='create';
$header='Ajouter un nouveau produit';
?>


<?php require 'composants/head.php'; ?>
<?php require 'composants/nav.php'; ?>
<?php require 'composants/header.php'; ?>
<?php require 'composants/main.php'; ?>


<section class="bg-white dark:bg-gray-900">
   
    <div class="py-8 px-4 mx-auto max-w-2xl lg:py-16">
        <?php if($success) : ?>
    <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
        role="alert">
        Le produit
        <span class="font-medium">
            <?php echo $nom; ?>
        </span> 
        a été bien ajouté
    </div>
    <?php endif; ?>
        <h2 class="mb-4 text-xl font-bold text-gray-900 dark:text-white">
            Ajouter un nouveau produit
        </h2>
        <form action="create.php" method="POST" enctype="multipart/form-data">
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                <div class="sm:col-span-2">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Nom du produit
                    </label>
                    <input type="text" name="nom" id="nom"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Le bracelet" required="">
                </div>
                <div class="w-full">
                    <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Prix du produit
                    </label>
                    <input type="number" name="prix" id="price"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="$2999" required="">
                </div>

                <div>
                    <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Devise
                    </label>
                    <select id="devise" name="devise"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                        <option selected="">$</option>
                        <option value="TV">FC</option>
                    </select>
                </div>
                <div>
                    <label class=" block mb-2 text-sm font-medium text-gray-900 dark:text-white" for="image">
                        Image du produit
                    </label>
                    <input
                        class="bg-gray-50 border border-gray-300 block w-full text-sm text-gray-900  rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400"
                        id="image" type="file" name="image">
                </div>
                <div>
                    <label for="category" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Produit appartenant a l'etudiant
                    </label>
                    <select id="devise" name="etudiant_id"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                        <?php foreach($etudiants as $etudiant) : ?>

                        <option value="<?php echo $etudiant['id']?>">
                            <?php echo $etudiant['nom'] ?>
                        </option>

                        <?php endforeach; ?>

                    </select>
                    <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-blue bg-primary-700 rounded-lg focus:ring-4 focus:ring-primary-200 dark:focus:ring-primary-900 hover:bg-primary-800">
                        AJouter
                    </button>
                </div>
        </form>
    </div>
</section>

<?php require 'composants/footer.php'?>