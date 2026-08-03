@extends('arsha.app',['title' => "Ajouter une voiture"])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@section('content')

<style>


    .banniere::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 80vh;
        margin-top: 40px;
        background: rgba(0, 0, 0, 0.7); /* Noir avec une opacité de 50% */
        z-index: 2;
    }

        .banniere * {
        position: relative;
        z-index: 3; /* Le contenu de la section reste au-dessus de l'overlay */
    }


    .upload-area {
      border-radius: 10px;
      width: 100%;
      background-color:white;
      padding: 20px;
      text-align: center;
      margin-bottom: 20px;
    }

    .upload-area:hover {
      border-color: #333;
    }
    #fileInput {
      display: none;
    }
    .image-preview {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }
    .image-preview img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 5px;
    }

    .image-preview-best {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }
    .image-preview-best img {
      width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 5px;
    }
  </style>



<section id="hero" class="banniere" style="
 background-image:url('../arsha/assets/img/integrez.png');
        background-repeat: no-repeat;
        background-size: cover;

        background-position:center;" class="d-flex align-items-center">
    <div class="container">
        <div class="row" style="color:white;padding-top:200px;">

            <div class="col-lg-6">
                <h5 style="font-family:'Ubuntu';">Vous possédez un véhicule?
                    Rejoignez notre flotte et commencez à gagner de l'argent!
                    Vous pouvez intégrer votre voiture à notre service de location.
                    Bénéficiez de notre vaste base de clients et de notre gestion professionnelle.
                    Inscrivez-vous dès aujourd'hui et laissez votre véhicule travailler pour vous!</h5>

            </div>
            <div class="col-lg-2">

            </div>
            <div class="col-lg-4" style="color:white; text-align:right;">
                <h1 style="font-family:'Ubuntu';color:white; text-align:right;">Rentabilisez votre véhicule</h1>
                <a href="https://play.google.com/store/apps/details?id=com.eyalocar" target="_blank">
                    <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/playstore.png" alt="Get it on Google Play">
                </a>
                <a href="https://apps.apple.com/bj/app/eyalocar/id6463830690?l=fr-FR" target="_blank">
                <img style="width:40%;margin-bottom:10px" src="{{ asset('img') }}/appstore.png" alt="Download on the App Store">
                </a>
            </div>

</div>
     <div>
     </div>
   </div>
   </section>

   <style>
    input, select, textarea {
    font-family:'Ubuntu';
    border-radius: 10px 10px 10px 10px;
    width: 100%;
    padding: 15px;
    padding-left:15px;
    border: none;
    border-bottom: 1px solid #114912;
    margin-top: 6px;
    margin-bottom: 16px;
    resize: vertical;
    }

    label{
    font-weight:bold;
    color:white;
    font-size:14px;
    }


    .containera {
    border-radius: 5px;
    background-color: #f2f2f2;
    padding: 20px;
    }
    </style>

<section class="alerte-section" >
<div class="container">
<div class="row" style="padding-top:50px">
    <div class="col-lg-3" style="background-color:#114912;padding:30px">
        <form action="/ajouter-voiture" method="post" enctype="multipart/form-data">
            @csrf

            <h4 style="color:white;font-family:'Ubuntu'; margin:20px;text-align:center;">La solution idéale pour votre location de voiture</h4>

            <input required type="text" maxlength="100" id="nameInput" name="car_name" placeholder="Nom du véhicule">

        <select name="car_category" required>
            <option hidden selected >Type de véhicule</option>
            @foreach($categories as $cat)
            <option value="{{$cat->id}}">{{$cat->category_name }}</option>
            @endforeach
            </select>

        <label>Importation de photo</label>
        <div class="upload-area" id="uploadArea">
            <img src="../arsha/assets/img/plus.png" alt="Ajouter" style="width: 24px; height: 24px; vertical-align: middle;">
            <br><span style="font-weight:600;">Ajouter des photos</span> <br>
            ou faites un glisser déposer
        </div>
        <input type="file" id="fileInput" name="images[]" accept="image/*" multiple>
        <input type="file" id="fileInputExterior" name="car_exterior_img" accept="image" hidden>
        <input type="file" id="fileInputInterior" name="car_interior_img" accept="image" hidden>
        <input type="file" id="fileInputRear" name="car_rear_img" accept="image" hidden>
        <input type="file" id="fileInputFront" name="car_front_img" accept="image" hidden>



        <input required type="number" min="0"  name="car_price" placeholder="Prix journalier">
        <input required type="text" maxlength="100"  name="car_reg_no" placeholder="Immatriculation">
        <input required type="number" id="lname"   min="{{ date("Y") - 8}}" max="{{ date("Y") }}" name="car_year" placeholder="Année du véhicule">

        <label>Description</label>
        <p style="color:white;font-family:'Ubuntu';font-weight:100;font-size:12px;">Indiquez nous tout autres renseignement sur votre véhicule que vous n’avez pas encore inclus</p>
        <textarea id="descriptionInput" required type="text" maxlength="255"  name="car_features" placeholder="Description"></textarea>



        <input type="submit" class="button-link" value="Ajouter">
        </form>
    </div>

    <div class="col-lg-6" style="padding:30px">
        <div class="image-preview-best" id="imagePreviewBest">
            <img style="" src="{{ asset('arsha') }}/assets/img/download.jpg">
        </div>
        <h1 id="nameDisplay" style="font-family:'Ubuntu';font-weight:700;padding-top:30px"> NOM DU VEHICULE</h1>
        <h6 id="descriptionDisplay" style="font-family:'Ubuntu';font-weight:300;text-align:justify;"> Lorem ipsum dolor sit
            amet consectetur. Duis sed quis nunc sapien. Vivamus facilisis proin molestie in purus.
            Imperdiet condimentum nulla vitae elementum consequat. Volutpat diam ut pellentesque arcu sit tempor ac sit. Eget pellentesque purus rhoncus arcu aliquam velit. Elementum ac integer bibendum at et ac eget maecenas.
            Cras nec at libero laoreet. Dolor dictum.</h6>

    </div>

    <div class="col-lg-3 col-md-3 col-xs-3">
        <div class="image-preview" id="imagePreview">
            <img style="" src="{{ asset('arsha') }}/assets/img/download.jpg">
            <img style="" src="{{ asset('arsha') }}/assets/img/download.jpg">
            <img style="" src="{{ asset('arsha') }}/assets/img/download.jpg">
        </div>

    </div>

</div>
</div>
</div>
</section>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const fileInputExterior = document.getElementById('fileInputExterior');
    const fileInputInterior = document.getElementById('fileInputInterior');
    const fileInputRear = document.getElementById('fileInputRear');
    const fileInputFront = document.getElementById('fileInputFront');

    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewBest = document.getElementById('imagePreviewBest');
    let images = [];

    // Ouvrir l'explorateur de fichiers en cliquant sur la zone
    uploadArea.addEventListener('click', () => fileInput.click());

    // Gérer l'upload via glisser-déposer
    uploadArea.addEventListener('dragover', (e) => {
      e.preventDefault();
      uploadArea.style.borderColor = '#333';
    });

    uploadArea.addEventListener('dragleave', () => {
      uploadArea.style.borderColor = '#ccc';
    });

    uploadArea.addEventListener('drop', (e) => {
      e.preventDefault();
      uploadArea.style.borderColor = '#ccc';
      const files = e.dataTransfer.files;
      handleFiles(files);
    });

    // Gérer l'upload via l'input file
    fileInput.addEventListener('change', () => {
      handleFiles(fileInput.files);
    });

    let selectedFiles = [];

    function handleFiles(files) {
        const filesArray = Array.from(files);
        if (selectedFiles.length + filesArray.length > 4) {
            alert("Vous ne pouvez télécharger que 4 images au maximum !");
            return;
        }

        filesArray.forEach(file => {
            if (!file.type.startsWith('image/')) return; // Vérifier si le fichier est une image
            selectedFiles.push(file); // Ajouter le fichier directement sans FileReader
        });

        displayImages(); // Mettre à jour l'affichage
    }

    function displayImages() {
        imagePreview.innerHTML = '';
        imagePreviewBest.innerHTML = '';

        if (selectedFiles.length > 0) {
            const firstImg = document.createElement('img');
            firstImg.src = URL.createObjectURL(selectedFiles[0]);
            imagePreviewBest.appendChild(firstImg);
        }

        selectedFiles.forEach((file, index) => {
            if (index > 0) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                imagePreview.appendChild(img);
            }
        });

        // Si 4 images sont téléchargées, assigner les fichiers aux champs cachés
        if (selectedFiles.length === 4) {
            fileInputExterior.files = new FileListItem([selectedFiles[0]]);
            fileInputInterior.files = new FileListItem([selectedFiles[1]]);
            fileInputRear.files = new FileListItem([selectedFiles[2]]);
            fileInputFront.files = new FileListItem([selectedFiles[3]]);
        }
    }

    // Fonction pour créer un FileList personnalisé (non nativement disponible)
    function FileListItem(files) {
        const dataTransfer = new DataTransfer();
        files.forEach(file => dataTransfer.items.add(file));
        return dataTransfer.files;
    }

    // Sélection des éléments HTML
    const nameInput = document.getElementById('nameInput');
    const descriptionInput = document.getElementById('descriptionInput');
    const nameDisplay = document.getElementById('nameDisplay');
    const descriptionDisplay = document.getElementById('descriptionDisplay');

    // Fonction pour tout mettre en majuscules
    function upperCaseName(name) {
      return name.toUpperCase();
    }

    // Écouter les changements dans le champ du nom
    nameInput.addEventListener('input', function() {
      const name = nameInput.value;
      nameDisplay.textContent = `${upperCaseName(name)}`;
    });

    // Écouter les changements dans le champ de la description
    descriptionInput.addEventListener('input', function() {
      const description = descriptionInput.value;
      descriptionDisplay.textContent = `${description}`;
    });
  </script>


@endsection
