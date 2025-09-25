<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shai RCM Savings Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="bg-white rounded-2xl shadow-xl inline-block px-8 py-4 mb-4">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Shai RCM Savings Calculator</h1>
                <p class="text-lg text-gray-600">Discover how much you can save with Shai's Revenue Cycle Management solutions</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Input Form -->
            <div class="xl:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                    <h2 class="text-2xl font-semibold mb-6 text-gray-800 border-b pb-3">Enter Your Current RCM Metrics</h2>
                    
                    <form id="calculatorForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Current Metrics -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-blue-700 mb-4 flex items-center">
                                <i class="fas fa-chart-line mr-2"></i>Current RCM Metrics
                            </h3>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Number of Patients per Month *
                            </label>
                            <input type="number" name="patients_per_month" value="1000" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="1" required>
                            <p class="text-xs text-gray-500 mt-1">Total patients or claims processed monthly</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current RCM Cost per Patient ($) *
                            </label>
                            <input type="number" name="rcm_cost_per_patient" value="50" step="0.01"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0" required>
                            <p class="text-xs text-gray-500 mt-1">Average cost spent on RCM per patient</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Denial Rate (%) *
                            </label>
                            <input type="number" name="denial_rate" value="10" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0" max="100" required>
                            <p class="text-xs text-gray-500 mt-1">% of claims denied currently</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Current Write-off Rate (%) *
                            </label>
                            <input type="number" name="write_off_rate" value="5" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0" max="100" required>
                            <p class="text-xs text-gray-500 mt-1">% of revenue lost to write-offs</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Average Days in AR *
                            </label>
                            <input type="number" name="ar_days" value="45" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0" required>
                            <p class="text-xs text-gray-500 mt-1">Average days to receive payment</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Average Reimbursement Rate (%) *
                            </label>
                            <input type="number" name="reimbursement_rate" value="85" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0" max="100" required>
                            <p class="text-xs text-gray-500 mt-1">% of billed amount reimbursed</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Staffing Cost for RCM ($/month)
                            </label>
                            <input type="number" name="staffing_cost" value="20000" step="100"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   min="0">
                            <p class="text-xs text-gray-500 mt-1">Cost of staff managing billing (optional)</p>
                        </div>

                        <!-- Shai Improvements -->
                        <div class="md:col-span-2 mt-4">
                            <h3 class="text-lg font-semibold text-green-700 mb-4 flex items-center">
                                <i class="fas fa-rocket mr-2"></i>Expected Shai Improvements
                            </h3>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Denial Rate Improvement (%)
                            </label>
                            <input type="number" name="shai_denial_improvement" value="3" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   min="0" max="100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Write-off Reduction (%)
                            </label>
                            <input type="number" name="shai_writeoff_reduction" value="2" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   min="0" max="100">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                AR Days Reduction
                            </label>
                            <input type="number" name="shai_ar_reduction" value="10"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   min="0">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Staffing Cost Reduction (%)
                            </label>
                            <input type="number" name="shai_staffing_reduction" value="15" step="0.1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   min="0" max="100">
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-lg font-semibold text-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-200 transform hover:scale-105">
                                <i class="fas fa-calculator mr-2"></i>Calculate My Savings
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Warning Message -->
                <div id="warningMessage" class="hidden bg-yellow-50 border border-yellow-200 rounded-2xl p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-xl mr-3"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-800">Note: Using Industry Defaults</h4>
                            <p class="text-yellow-700 text-sm">Some inputs are approximate. Savings are estimates and may vary.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results Section -->
            <div class="xl:col-span-1">
                <div id="resultsSection" class="hidden">
                    <!-- Summary Card -->
                    <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">Your Potential Savings</h3>
                        
                        <div class="text-center mb-6">
                            <div class="text-4xl font-bold text-green-600 mb-2" id="annualSavings">$0</div>
                            <div class="text-lg text-gray-600">Annual Savings</div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="text-center p-3 bg-blue-50 rounded-lg">
                                <div class="font-semibold text-blue-700" id="monthlySavings">$0</div>
                                <div class="text-blue-600">Monthly</div>
                            </div>
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <div class="font-semibold text-green-700" id="denialSavings">$0</div>
                                <div class="text-green-600">Denial Savings</div>
                            </div>
                            <div class="text-center p-3 bg-purple-50 rounded-lg">
                                <div class="font-semibold text-purple-700" id="writeoffSavings">$0</div>
                                <div class="text-purple-600">Write-off Savings</div>
                            </div>
                            <div class="text-center p-3 bg-orange-50 rounded-lg">
                                <div class="font-semibold text-orange-700" id="arSavings">$0</div>
                                <div class="text-orange-600">AR Savings</div>
                            </div>
                        </div>
                    </div>

                    <!-- Chart -->
                    <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800">Savings Breakdown</h3>
                        <canvas id="savingsChart" height="200"></canvas>
                    </div>

                    <!-- Action Buttons -->
                    <div class="bg-white rounded-2xl shadow-xl p-6">
                        <div class="space-y-4">
                            <button id="saveResultsBtn" 
                                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-envelope mr-2"></i>Save & Email Results
                            </button>
                            <button class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                                <i class="fas fa-calendar mr-2"></i>Schedule a Demo
                            </button>
                            <button onclick="window.print()" 
                                    class="w-full bg-gray-600 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-200">
                                <i class="fas fa-print mr-2"></i>Print Report
                            </button>
                            <a href="leads.php" 
                               class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition duration-200 text-center block">
                                <i class="fas fa-users mr-2"></i>View All Leads
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Welcome Card -->
                <div id="welcomeCard" class="bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl shadow-xl p-8 text-white text-center">
                    <i class="fas fa-calculator text-6xl mb-4 opacity-90"></i>
                    <h3 class="text-2xl font-bold mb-2">Welcome to Shai RCM Calculator</h3>
                    <p class="opacity-90 mb-6">Enter your current RCM metrics to discover how much you can save with Shai's solutions.</p>
                    <div class="space-y-3 text-left">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 opacity-90"></i>
                            <span>Reduce denial rates</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 opacity-90"></i>
                            <span>Accelerate payments</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 opacity-90"></i>
                            <span>Cut operational costs</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lead Capture Modal -->
    <div id="leadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 m-4 max-w-md w-full">
            <h3 class="text-xl font-semibold mb-4">Save Your Results</h3>
            <form id="leadForm">
                <div class="space-y-4">
                    <input type="text" name="name" placeholder="Full Name" 
                           class="w-full p-3 border border-gray-300 rounded-lg" required>
                    <input type="email" name="email" placeholder="Email Address" 
                           class="w-full p-3 border border-gray-300 rounded-lg" required>
                    <input type="text" name="phone" placeholder="Phone Number" 
                           class="w-full p-3 border border-gray-300 rounded-lg">
                    <input type="text" name="title" placeholder="Job Title" 
                           class="w-full p-3 border border-gray-300 rounded-lg">
                    <input type="text" name="organization" placeholder="Organization" 
                           class="w-full p-3 border border-gray-300 rounded-lg">
                    <div class="flex items-center">
                        <input type="checkbox" name="contact_consent" id="contactConsent" class="mr-2">
                        <label for="contactConsent" class="text-sm">I agree to be contacted about Shai solutions</label>
                    </div>
                </div>
                <div class="flex space-x-3 mt-6">
                    <button type="button" onclick="closeLeadModal()" 
                            class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold">Cancel</button>
                    <button type="submit" 
                            class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">Save Results</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let savingsChart = null;
        let currentSessionId = '<?php echo session_id(); ?>';
        let latestCalculationResults = null; // New global variable to store results

        document.getElementById('calculatorForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            data.session_id = currentSessionId;
            
            try {
                const response = await fetch('api/calculate.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    latestCalculationResults = result.data; // Store the results
                    displayResults(result.data);
                    currentSessionId = result.session_id;
                    
                    // Show warning if defaults were used
                    if (result.used_defaults && result.used_defaults.length > 0) {
                        document.getElementById('warningMessage').classList.remove('hidden');
                    } else {
                        document.getElementById('warningMessage').classList.add('hidden');
                    }
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error calculating savings: ' + error.message);
            }
        });

        function displayResults(data) {
            // Show results section
            document.getElementById('resultsSection').classList.remove('hidden');
            document.getElementById('welcomeCard').classList.add('hidden');
            
            // Update summary numbers
            document.getElementById('annualSavings').textContent = formatCurrency(data.savings.total_annual_savings);
            document.getElementById('monthlySavings').textContent = formatCurrency(data.savings.total_monthly_savings);
            document.getElementById('denialSavings').textContent = formatCurrency(data.savings.denial_savings);
            document.getElementById('writeoffSavings').textContent = formatCurrency(data.savings.writeoff_savings);
            document.getElementById('arSavings').textContent = formatCurrency(data.savings.ar_savings);
            
            // Update chart
            updateSavingsChart(data.savings);
        }

        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(amount);
        }

        function updateSavingsChart(savings) {
            const ctx = document.getElementById('savingsChart').getContext('2d');
            
            if (savingsChart) {
                savingsChart.destroy();
            }
            
            savingsChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Denial Savings', 'Write-off Savings', 'AR Savings', 'Staffing Savings'],
                    datasets: [{
                        data: [
                            savings.denial_savings,
                            savings.writeoff_savings,
                            savings.ar_savings,
                            savings.staffing_savings
                        ],
                        backgroundColor: [
                            '#3B82F6', // blue
                            '#8B5CF6', // purple
                            '#F59E0B', // orange
                            '#10B981'  // green
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Lead capture functionality
        document.getElementById('saveResultsBtn').addEventListener('click', function() {
            document.getElementById('leadModal').classList.remove('hidden');
        });

        function closeLeadModal() {
            document.getElementById('leadModal').classList.add('hidden');
        }

        document.getElementById('leadForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            data.session_id = currentSessionId;
            data.results_data = latestCalculationResults; // Include the stored results
            
            try {
                const response = await fetch('api/save_lead.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Thank you! Your results have been saved. We will contact you soon.');
                    closeLeadModal();
                    document.getElementById('leadForm').reset();
                } else {
                    alert('Error: ' + result.error);
                }
            } catch (error) {
                alert('Error saving your information: ' + error.message);
            }
        });

        // Real-time validation
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('blur', function() {
                const value = parseFloat(this.value);
                const min = parseFloat(this.min);
                const max = parseFloat(this.max);
                
                if (this.value !== '' && !isNaN(value)) {
                    if (!isNaN(min) && value < min) {
                        this.value = min;
                    } else if (!isNaN(max) && value > max) {
                        this.value = max;
                    }
                }
            });
        });
    </script>
</body>
</html>
