<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Barcode</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .barcode {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            grid-template-rows: repeat(8, 1fr);
            gap: 0;
            margin-bottom: 50px;
            font-family: Arial, sans-serif;
            border: 1px solid black;
            border-radius: 10px;
            page-break-inside: avoid;
        }

        .label {
            font-size: 16px;
            grid-column: span 1;
            font-weight: 900;
            border-bottom: 1px solid black; 
            border-right: 1px solid black;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 5px;
            padding-right: 5px;
            margin: 0;
        }

        .value {
            font-size: 23px;
            font-weight: 900;
            border-bottom: 1px solid black; 
            border-right: 1px solid black; 
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding-left: 5px;
        }

        .model-text {
            grid-column: span 10;
            grid-row: span 2;
            display: flex;
            align-items: center;
            justify-content: left;
            font-size: 35px;
            font-weight: 900;
            padding-left: 5px;
            margin: 0;
            line-height: 1.1;
            overflow-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        .color-text {
            grid-column: span 10;
            grid-row: span 2;
            display: flex;
            align-items: center;
            justify-content: left;
            font-size: 35px;
            font-weight: 900;
            padding-left: 5px;
            margin: 0;
            line-height: 1.1;
            overflow-wrap: break-word;
            word-break: break-word;
            white-space: normal;
        }

        .pass-qc {
            width: fit-content;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            text-align: center;
            margin: 0;
            width: 100%;
            font-size: 60px;
            grid-column: span 1;
            grid-row: span 9;
            display: flex;
            align-items: center;
            justify-content: center;
            border-top-left-radius: 10px;
        }
    </style>
    <script>
        window.onload = function() {
            window.print();
        }
        window.onafterprint = function() {
            window.close();
        };
    </script>
</head>
<body>
    <?php foreach ($barcodes as $item): ?>
        <?php for ($i = 0; $i < $item['print_count']; $i++): ?>
            <div class="barcode">

                <!-- MODEL -->
                <h3 class="label" style="grid-row: span 2;">MODEL</h3>
                <p class="model-text" style="border-bottom: 1px solid black; border-right: 1px solid black; ">
                    <?= htmlspecialchars($item['model']) ?>
                </p>

                <!-- QC PASS -->
                <h3 class="pass-qc">QC PASS</h3>

                <!-- COLOR -->
                <h3 class="label" style="grid-row: span 2;">COLOR</h3>
                <p class="color-text" style="border-bottom: 1px solid black; border-right: 1px solid black; ">
                    <?= htmlspecialchars($item['color']) ?>
                </p>

                <!-- SIZE + ITEM -->
                <h3 class="value" style="grid-column: span 3;">SIZE</h3>
                <p class="value" style="grid-column: span 2; display: flex; align-items: center; justify-content: left;">HSK J</p>
                <p class="value" style="grid-column: span 6; display: flex; align-items: center; justify-content: left;">
                    <?= $item['item'] ?>
                </p>
                <p class="value" style="grid-column: span 3; grid-row: span 2; font-size: 60px">
                    <?= $item['size'] ?>
                </p>

                <!-- SHIFT -->
                <p class="value" style="grid-column: span 1;"><?= $shift ?></p>
                <p class="value" style="grid-column: span 1;"></p>
                <p class="value" style="grid-row: span 1; grid-column: span 6"></p>

               <?php $position = isset($_GET['position']) ? $_GET['position'] : ''; ?>

                <?php if ($position === '' || $position === 'left'): ?>
                    <!-- BARCODE IMAGE -->
                    <img class="value" src="<?= $item['barcode_img'] ?>" alt="Barcode" width="80"
                        style="grid-column: span 1; grid-row: span 2; border: none; border-right: 1px solid black; padding-right: 5px; padding-top: 5px"> 

                    <!-- ORIGINAL BARCODE -->
                    <p class="value" style="font-size: 16px; grid-column: span 7; grid-row: span 2; border: none; border-right: 1px solid black;">
                        <?= $item['original_barcode'] ?>
                    </p>
                <?php elseif ($position === 'right'): ?>
                    <!-- ORIGINAL BARCODE -->
                    <p class="value" style="font-size: 16px; grid-column: span 7; grid-row: span 2; border: none; border-right: 1px solid black;">
                        <?= $item['original_barcode'] ?>
                    </p>

                    <!-- BARCODE IMAGE -->
                    <img class="value" src="<?= $item['barcode_img'] ?>" alt="Barcode" width="80"
                        style="grid-column: span 1; grid-row: span 2; border: none; border-right: 1px solid black; padding-right: 5px; padding-top: 5px"> 
                <?php endif; ?>

                <!-- QTY -->
                <p class="value" style="grid-column: span 1; border: none; border-right: 1px solid black;">QTY</p>
                <p class="value" style="grid-column: span 2; border-bottom: none; font-size: 30px;">
                    <?= $item['quantity'] ?>
                </p>
            </div>
        <?php endfor; ?>
    <?php endforeach; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const models = document.querySelectorAll(".model-text");
            const colors = document.querySelectorAll(".color-text");

            models.forEach(el => {
                const textLength = el.textContent.trim().length;
                let fontSize = 37;

                if (textLength > 40 && textLength <= 50) {
                    fontSize = 30;
                } else if (textLength > 50 && textLength <= 100) {
                    fontSize = 26;
                } else if (textLength > 100) {
                    fontSize = 20;
                }

                el.style.fontSize = fontSize + "px";
            });

            colors.forEach(el => {
                const textLength = el.textContent.trim().length;
                let fontSize = 35;

                if (textLength > 40 && textLength <= 50) {
                    fontSize = 28;
                } else if (textLength > 50 && textLength <= 100) {
                    fontSize = 24;
                } else if (textLength > 100) {
                    fontSize = 18;
                }

                el.style.fontSize = fontSize + "px";
            });
        });
    </script>
</body>
</html>
