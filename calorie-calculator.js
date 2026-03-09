document.getElementById('calorieForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form values
    const gender = document.querySelector('input[name="gender"]:checked').value;
    const age = parseInt(document.getElementById('age').value);
    const height = parseInt(document.getElementById('height').value);
    const weight = parseFloat(document.getElementById('weight').value);
    const activityLevel = parseFloat(document.querySelector('input[name="activity"]:checked').value);
    
    // Calculate BMR using Mifflin-St Jeor equation
    let bmr;
    if (gender === 'male') {
        bmr = 10 * weight + 6.25 * height - 5 * age + 5;
    } else {
        bmr = 10 * weight + 6.25 * height - 5 * age - 161;
    }
    
    // Calculate daily calorie needs
    const dailyCalories = bmr * activityLevel;
    
    // Calculate calorie goals
    const loseWeight = dailyCalories - 500;
    const maintainWeight = dailyCalories;
    const gainWeight = dailyCalories + 500;
    
    // Display results
    document.getElementById('bmrResult').textContent = Math.round(bmr) + ' calories/day';
    document.getElementById('calorieResult').textContent = Math.round(dailyCalories) + ' calories/day';
    document.getElementById('loseWeight').textContent = Math.round(loseWeight);
    document.getElementById('maintainWeight').textContent = Math.round(maintainWeight);
    document.getElementById('gainWeight').textContent = Math.round(gainWeight);
    
    // Show results container
    document.getElementById('results').style.display = 'block';
    
    // Smooth scroll to results
    document.getElementById('results').scrollIntoView({ behavior: 'smooth' });
});

// Reset form handler
document.querySelector('.reset-btn').addEventListener('click', function() {
    document.getElementById('results').style.display = 'none';
});