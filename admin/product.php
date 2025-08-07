<!DOCTYPE html>
<html>

<head>
    <title>Add Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 50px;
        }

        form {
            background: #fff;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 500px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #176E79;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0a5761;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        label {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 5px;
    display: block;
    color: #333;
}

select {
    width: 100%;
    max-width: 400px;
    padding: 10px 12px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background-color: #fff;
    color: gray;
    font-size: 13px;
    transition: border-color 0.3s ease;
}

select:focus {
    border-color: #176E79;
    outline: none;
}

@media (max-width: 480px) {
    label {
        font-size: 15px;
    }

    select {
        font-size: 15px;
        padding: 9px 10px;
    }
}

    </style>
</head>

<body>



    <form id="productForm" action="database.php" method="POST" enctype="multipart/form-data" style="max-width:400px; margin:auto;">
    <h2>Add Product</h2>


    <label for="name">Product Name:</label>
    <input type="text" name="name" id="name" placeholder="Product Name" required><br>
    <div class="error" id="nameError"></div><br>

    <label for="skin_type">Skin Type:</label>
    <input type="text" name="skin_type" id="skin_type" placeholder="Skin Type" required><br>
    <div class="error" id="skinTypeError"></div><br>

    <!-- Add this below the Skin Type input -->
<label for="makeup_type">Makeup Type:</label>
<select name="makeup_type" id="makeup_type" required>
    <option value="">-- Select Makeup Type --</option>
    <option value="Face">Face</option>
    <option value="Lips">Lips</option>
    <option value="Eyes">Eyes</option>
    <option value="Nails">Nails</option>
    <option value="Hair">Hair</option>
</select><br><br>

<label for="color">Color:</label>
<select name="color" id="color" required>
    <option value="">-- Select Color --</option>
    <option value="Red">Red</option>
    <option value="Pink">Pink</option>
    <option value="Coral">Coral</option>
    <option value="Brown">Brown</option>
    <option value="Black">Black</option>
    <option value="Purple">Purple</option>

</select><br><br>


    <label for="price">Price:</label>
    <input type="number" name="price" placeholder="Price" required><br><br>

    <label for="image">Product Image:</label>
    <input type="file" name="image" accept="image/*" required><br><br>

    <button type="submit" name="submit">Add Product</button>
</form>


    <script>
        document.getElementById("productForm").addEventListener("submit", function (e) {
            let valid = true;

            const name = document.getElementById("name").value.trim();
            const skinType = document.getElementById("skin_type").value.trim();

            const nameError = document.getElementById("nameError");
            const skinTypeError = document.getElementById("skinTypeError");

            nameError.textContent = "";
            skinTypeError.textContent = "";

            if (!isNaN(name)) {
                nameError.textContent = "Product name should not be a number.";
                valid = false;
            }

            if (!isNaN(skinType)) {
                skinTypeError.textContent = "Skin type should not be a number.";
                valid = false;
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    </script>

</body>

</html>



