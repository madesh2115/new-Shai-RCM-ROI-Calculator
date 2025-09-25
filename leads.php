<?php
require_once 'includes/config.php';
require_once 'includes/functions.php'; // Assuming functions.php might have useful functions, though not strictly needed for just fetching leads.

// Fetch all leads from the database
function getAllLeads($pdo) {
    $stmt = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$leads = getAllLeads($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shai RCM Leads</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <div class="bg-white rounded-2xl shadow-xl inline-block px-8 py-4 mb-4">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Shai RCM Leads</h1>
                <p class="text-lg text-gray-600">All captured leads from the Savings Calculator</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
            <div class="overflow-x-auto">
                <?php if (!empty($leads)): ?>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Phone
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Organization
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Annual Savings
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contact Consent
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Search Data
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($leads as $lead): ?>
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($lead['name']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo htmlspecialchars($lead['email']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo htmlspecialchars($lead['phone']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo htmlspecialchars($lead['organization']); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php 
                                            $results_data = json_decode($lead['results_data'], true);
                                            echo isset($results_data['savings']['total_annual_savings']) ? '$' . number_format($results_data['savings']['total_annual_savings'], 0) : 'N/A';
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo $lead['contact_consent'] ? 'Yes' : 'No'; ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <?php echo date('Y-m-d H:i', strtotime($lead['created_at'])); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        <button class="view-data-btn bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-xs" data-results='<?php echo htmlspecialchars($lead['results_data'], ENT_QUOTES, 'UTF-8'); ?>'>
                                            View Data
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-gray-600 text-center py-4">No leads captured yet.</p>
                <?php endif; ?>
            </div>
            <div class="mt-6 text-center">
                <a href="index.php" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-arrow-left mr-2"></i> Back to Calculator
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Structure -->
    <div id="dataModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-3/4 md:w-1/2 shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center pb-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Search Data Details</h3>
                <button class="close-modal-btn text-gray-400 hover:text-gray-500">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-2 px-7 py-3">
                <div id="modal-data-content" class="text-sm text-gray-700 bg-gray-100 p-4 rounded overflow-auto max-h-96"></div>
            </div>
            <div class="items-center px-4 py-3">
                <button id="closeModal" class="px-4 py-2 bg-blue-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const viewButtons = document.querySelectorAll('.view-data-btn');
            const dataModal = document.getElementById('dataModal');
            const modalDataContent = document.getElementById('modal-data-content');
            const closeModalBtns = document.querySelectorAll('.close-modal-btn, #closeModal');

            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const resultsData = JSON.parse(this.dataset.results);
                    modalDataContent.innerHTML = formatResultsData(resultsData);
                    dataModal.classList.remove('hidden');
                });
            });

            closeModalBtns.forEach(button => {
                button.addEventListener('click', function() {
                    dataModal.classList.add('hidden');
                });
            });

            // Close modal when clicking outside of it
            window.addEventListener('click', function(event) {
                if (event.target === dataModal) {
                    dataModal.classList.add('hidden');
                }
            });

            function formatResultsData(data) {
                let html = '<div class="space-y-6">';

                const formatValue = (key, value) => {
                    if (typeof value === 'number') {
                        if (key.includes('cost') || key.includes('charges') || key.includes('savings')) {
                            return `$${value.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 })}`;
                        }
                        if (key.includes('rate') || key.includes('improvement')) {
                            return `${value}%`;
                        }
                    }
                    return value;
                };

                const renderSection = (title, obj) => {
                    let sectionHtml = `<div class="bg-white shadow-md rounded-lg p-4">
                                        <h4 class="text-lg font-bold text-gray-800 mb-3">${title}</h4>
                                        <ul class="space-y-2">`;
                    for (const key in obj) {
                        if (obj.hasOwnProperty(key)) {
                            const label = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()); // Format key to readable label
                            sectionHtml += `<li class="flex justify-between items-center">
                                                <span class="text-gray-600 font-medium">${label}:</span>
                                                <span class="text-gray-800 font-semibold">${formatValue(key, obj[key])}</span>
                                            </li>`;
                        }
                    }
                    sectionHtml += `</ul></div>`;
                    return sectionHtml;
                };

                if (data.baseline) {
                    html += renderSection('Baseline Costs', data.baseline);
                }
                if (data.improved) {
                    html += renderSection('Improved Costs', data.improved);
                }
                if (data.savings) {
                    html += renderSection('Savings', data.savings);
                }
                if (data.improvement_rates) {
                    html += renderSection('Improvement Rates', data.improvement_rates);
                }

                html += '</div>';
                return html;
            }
        });
    </script>
</body>
</html>
