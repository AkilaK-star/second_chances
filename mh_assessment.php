<?php
// Corrected includes using __DIR__
include __DIR__ . '/db.php';
include __DIR__ . '/helpers.php';
include __DIR__ . '/middleware.php';

requireLogin();
requireRole('user'); // Only ex-prisoners can access

$prediction = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form inputs
    $data = [
        "Gender" => $_POST['Gender'],
        "Country" => $_POST['Country'],
        "Occupation" => $_POST['Occupation'],
        "self_employed" => $_POST['self_employed'],
        "family_history" => $_POST['family_history'],
        "treatment" => $_POST['treatment'],
        "Days_Indoors" => intval($_POST['Days_Indoors']),
        "Growing_Stress" => $_POST['Growing_Stress'],
        "Changes_Habits" => $_POST['Changes_Habits'],
        "Mental_Health_History" => $_POST['Mental_Health_History'],
        "Mood_Swings" => $_POST['Mood_Swings'],
        "Coping_Struggles" => $_POST['Coping_Struggles'],
        "Work_Interest" => $_POST['Work_Interest'],
        "Social_Weakness" => $_POST['Social_Weakness'],
        "care_options" => $_POST['care_options']
    ];

    // Call Flask API
    $ch = curl_init("http://127.0.0.1:5000/predict");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    $prediction = $result['prediction'] ?? 'Error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Mental Health Assessment - Second Chances</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: rgb(236 202 202); margin: 0; padding: 20px;">

<div style="
    max-width: 700px;
    margin: 40px auto;
    background-color: #fff;
    padding: 40px 5vw;
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    ">
    <h2 style="text-align: center; color: #3b2f2f; margin-bottom: 40px; font-weight: 700; letter-spacing: 1.2px;">
        Mental Health Assessment
    </h2>

    <?php if ($prediction): ?>
        <div style="
            background-color: <?= $prediction == 'High Risk' ? 'rgba(248, 215, 218, 0.9)' : 'rgba(212, 237, 218, 0.9)' ?>;
            color: <?= $prediction == 'High Risk' ? '#721c24' : '#155724' ?>;
            padding: 20px 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 2px solid <?= $prediction == 'High Risk' ? '#f5c6cb' : '#c3e6cb' ?>;
            font-weight: 700;
            text-align: center;
            font-size: 18px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            ">
            Assessment Result: <?= htmlspecialchars($prediction) ?><br />
            <small style="font-weight: 400; font-size: 14px;">
                <?php if ($prediction == 'High Risk'): ?>
                    Please consider consulting a mental health professional.
                <?php else: ?>
                    Your mental health risk appears low. Keep maintaining a healthy routine.
                <?php endif; ?>
            </small>
        </div>
    <?php endif; ?>

    <form method="post" style="display: flex; flex-wrap: wrap; gap: 20px; max-width: 700px; margin: 0 auto;">

        <?php
        // Helper to wrap each input/select with label in a flex item box
        function flexFieldWrapper($content) {
            echo "<div style='flex: 1 1 45%; min-width: 280px; display: flex; flex-direction: column;'>";
            echo $content;
            echo "</div>";
        }

        function selectField($name, $options, $label) {
            $html = "<label for='$name' style='color: #3b2f2f; font-weight: 600; margin-bottom: 6px;'>$label</label>";
            $html .= "<select id='$name' name='$name' required style='
                padding: 14px 16px;
                border-radius: 10px;
                border: 1.5px solid #bbb;
                font-size: 16px;
                color: #3b2f2f;
                box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
                transition: border-color 0.3s ease, box-shadow 0.3s ease;
                outline: none;
                ' 
                onfocus=\"this.style.borderColor='#007bff'; this.style.boxShadow='0 0 6px rgba(0, 123, 255, 0.4), inset 0 1px 3px rgba(0,0,0,0.1)';\" 
                onblur=\"this.style.borderColor='#bbb'; this.style.boxShadow='inset 0 1px 3px rgba(0,0,0,0.05)';\">
            ";
            foreach ($options as $option) {
                $html .= "<option value='$option'>$option</option>";
            }
            $html .= "</select>";

            flexFieldWrapper($html);
        }

        function inputField($id, $name, $label, $type = 'text', $min = null, $max = null) {
            $minAttr = $min !== null ? "min='$min'" : "";
            $maxAttr = $max !== null ? "max='$max'" : "";
            $html = "<label for='$id' style='color: #3b2f2f; font-weight: 600; margin-bottom: 6px;'>$label</label>";
            $html .= "<input id='$id' type='$type' name='$name' required $minAttr $maxAttr
                style=\"
                    padding: 14px 16px;
                    border-radius: 10px;
                    border: 1.5px solid #bbb;
                    font-size: 16px;
                    color: #3b2f2f;
                    box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
                    transition: border-color 0.3s ease, box-shadow 0.3s ease;
                    outline: none;
                \"
                onfocus=\"this.style.borderColor='#007bff'; this.style.boxShadow='0 0 6px rgba(0, 123, 255, 0.4), inset 0 1px 3px rgba(0,0,0,0.1)';\"
                onblur=\"this.style.borderColor='#bbb'; this.style.boxShadow='inset 0 1px 3px rgba(0,0,0,0.05)';\"
            >";
            flexFieldWrapper($html);
        }

        // Render fields
        selectField('Gender', ['Male', 'Female', 'Other'], 'Gender');
        inputField('Country', 'Country', 'Country');
        inputField('Occupation', 'Occupation', 'Occupation');
        selectField('self_employed', ['No', 'Yes'], 'Self Employed?');
        selectField('family_history', ['No', 'Yes'], 'Family History of Mental Health?');
        selectField('treatment', ['No', 'Yes'], 'Previously Treated?');
        inputField('Days_Indoors', 'Days_Indoors', 'Days Indoors', 'number', 0, 24);
        selectField('Growing_Stress', ['No', 'Yes'], 'Growing Stress?');
        selectField('Changes_Habits', ['No', 'Yes'], 'Changes in Habits?');
        selectField('Mental_Health_History', ['No', 'Yes'], 'Mental Health History?');
        selectField('Mood_Swings', ['No', 'Yes'], 'Mood Swings?');
        selectField('Coping_Struggles', ['No', 'Yes'], 'Coping Struggles?');
        selectField('Work_Interest', ['High', 'Medium', 'Low'], 'Work Interest');
        selectField('Social_Weakness', ['No', 'Yes'], 'Social Weakness?');
        selectField('care_options', ['No', 'Yes'], 'Care Options?');
        ?>

        <div style="flex-basis: 100%; text-align: center;">
            <button type="submit" style="
                padding: 18px 0;
                background-color: rgb(236 202 202);
                color: #3b2f2f;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                font-size: 18px;
                font-weight: 700;
                transition: background-color 0.3s ease, box-shadow 0.3s ease;
                box-shadow: 0 4px 8px rgba(236 202 202, 0.7);
                width: 250px;
            "
            onmouseover="this.style.backgroundColor='#dca8a8'; this.style.boxShadow='0 6px 14px rgba(220, 168, 168, 0.9)'"
            onmouseout="this.style.backgroundColor='rgb(236 202 202)'; this.style.boxShadow='0 4px 8px rgba(236 202 202, 0.7)'"
            >
                Submit Assessment
            </button>
        </div>
    </form>
</div>

</body>
</html>
