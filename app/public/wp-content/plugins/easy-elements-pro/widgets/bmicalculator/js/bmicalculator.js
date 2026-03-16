(function($) {
    "use strict";
    window.calculateBMI = function() {
        let h = parseFloat(document.getElementById('eel_bmi_calculator_bmi_height').value);
        let w = parseFloat(document.getElementById('eel_bmi_calculator_weight').value);

        // Validate inputs
        if (!h || !w || h <= 0 || w <= 0) {
            alert("Please enter valid height and weight.");
            return;
        }

        // BMI calculation
        let bmi = w / ((h / 100) ** 2);
        bmi = parseFloat(bmi.toFixed(1));

        document.getElementById('eel_bmi_calculator_bmiValue').textContent = bmi;

        // BMI status
        let status = "";
        if (bmi < 18.5) status = "Underweight";
        else if (bmi < 24.9) status = "Normal";
        else if (bmi < 29.9) status = "Overweight";
        else status = "Obese";

        document.getElementById('eel_bmi_calculator_bmiStatus').textContent = status;
        document.getElementById('eel_bmi_calculator_resultBox').classList.remove('elel-bmi-calculator-result');

        // Scale fill
        let fill = document.getElementById('eel_bmi_calculator_scaleFill');

        // Mapping BMI with range 10–40
        let pct = ((bmi - 10) / 30) * 100;
        pct = Math.max(0, Math.min(pct, 100)); // clamp value between 0–100
        fill.style.width = pct + "%";

        // Color by category
        if (bmi < 18.5) fill.style.background = "#1e88e5";
        else if (bmi < 24.9) fill.style.background = "#2e7d32";
        else if (bmi < 29.9) fill.style.background = "#f9a825";
        else fill.style.background = "#c62828";
    }
})(jQuery);
