<?php
ob_start("ob_gzhandler"); // For GZIP compression to improve response time
header_remove('X-Powered-By'); // Remove X-Powered-By header
require_once 'config.php';
header('Content-Type: text/html; charset=utf-8');
$conn = getDBConnection();

// Fetch all active cities with their result times
$citiesQuery = "SELECT id, city_name, result_time FROM cities WHERE is_active = 1 ORDER BY display_order ASC";
$citiesResult = $conn->query($citiesQuery);
$cities = [];
while($row = $citiesResult->fetch_assoc()) {
    $cities[] = $row;
}
$conn->close();

// SEO Variables
$currentYear = date('Y');
$currentMonth = date('F');
$currentDate = date('F j, Y');

$pageTitle = "Rahu Satta | Live Results Today | Fastest Satta Matka $currentYear";
$pageDescription = "Rahu Satta: Fastest live results for Satta King & Satta Matka. Check accurate daily numbers for Rahu Satta, Gali, Desawar & Faridabad on rahusatta.com.";
$metaKeywords = "rahusatta, rahusatta.com, rahu satta result, satta king result, live satta, satta matka chart, delhi satta, desawar results, gali satta, faridabad satta, gaziyabad satta";

include 'includes/header.php';
?>
    <div class="loading" id="loadingIndicator" role="status" aria-live="polite">
        <div class="spinner"></div>
        <p>Loading data...</p>
    </div>

    <div class="filter-container">
        <div class="filter-group">
            <label for="yearFilter">Year</label>
            <select id="yearFilter" class="filter-select" aria-label="Select Year">
                <?php
                for($y = $currentYear; $y >= $currentYear - 5; $y--) {
                    echo "<option value='$y' " . ($y == $currentYear ? 'selected' : '') . ">$y</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="filter-group">
            <label for="monthFilter">Month</label>
            <select id="monthFilter" class="filter-select" aria-label="Select Month">
                <?php
                $currentMonthNum = date('m');
                $months = ['January', 'February', 'March', 'April', 'May', 'June', 
                           'July', 'August', 'September', 'October', 'November', 'December'];
                foreach($months as $index => $monthName) {
                    $monthNum = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                    echo "<option value='$monthNum' " . ($monthNum == $currentMonthNum ? 'selected' : '') . ">$monthName</option>";
                }
                ?>
            </select>
        </div>
        
        <button class="filter-btn" onclick="loadCalendarData()" aria-label="Load Satta Chart">📊 Load</button>
    </div>

    <section class="todays-results" id="live-results">
        <div class="container">
            <h2>📊 Today's Live Satta King Results - <?php echo $currentDate; ?></h2>
            <div class="todays-grid" id="todaysGrid"></div>
        </div>
    </section>

    <!-- Social Share - Adjusted for new design -->
    <section class="content-section" style="text-align: center;">
        <div class="container">
            <h2>📢 Share Live Results</h2>
            <div class="social-buttons" style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
                <a href="https://api.whatsapp.com/send?text=Check%20Live%20Rahu%20Satta%20Results%20Today%20at%20https://rahusatta.com" target="_blank" class="filter-btn" style="text-decoration: none; background: #25D366;">WhatsApp</a>
                <a href="https://t.me/share/url?url=https://rahusatta.com&text=Check%20Live%20Rahu%20Satta%20Results%20Today" target="_blank" class="filter-btn" style="text-decoration: none; background: #0088cc;">Telegram</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=https://rahusatta.com" target="_blank" class="filter-btn" style="text-decoration: none; background: #1877F2;">Facebook</a>
            </div>
        </div>
    </section>

    <section class="calendar-wrapper" id="satta-chart">
        <div class="container">
            <div class="calendar-header">
                <h2>📅 Satta King Calendar Chart <?php echo $currentYear; ?></h2>
                <div class="month-year-title" id="monthYearTitle"></div>
            </div>
            <div class="calendar-table-wrapper">
                <div id="calendarContainer"></div>
            </div>
        </div>
    </section>

    <!-- Original SEO Content from Rahu Satta -->
    <section class="content-section">
        <div class="container">
            <h2>About Rahu Satta Official (rahusatta.com)</h2>
            <p><strong>Rahu Satta</strong> (also known as <strong>rahusatta</strong>) is a premier digital platform established to provide the most accurate and instantaneous live results for the Indian Satta Matka industry. Our primary mission is to offer transparency and speed to enthusiasts tracking Gali, Desawar, Faridabad, Gaziyabad, and local Rahu Satta markets across <strong>Delhi NCR, Haryana, Punjab, and Uttar Pradesh (UP)</strong>.</p>
            
            <div class="alert" style="background: rgba(0, 242, 255, 0.08); border-left: 4px solid #00f2ff; padding: 20px; border-radius: 0 8px 8px 0; margin: 20px 0;">
                <h3 style="color: #ffffff; font-size: 1.2em; margin-top: 0; margin-bottom: 10px; text-transform: uppercase;">⚡ Rahu Satta Quick Facts (<?php echo $currentYear; ?>)</h3>
                <ul style="color: #e2e8f0; list-style-type: none; padding-left: 0; margin-bottom: 0;">
                    <li style="margin-bottom: 8px;">⏱️ <strong>Update Speed:</strong> Instant, Real-time (0-second delay API).</li>
                    <li style="margin-bottom: 8px;">📍 <strong>Primary Markets:</strong> Delhi Darbar, Desawar, Gali, Faridabad, Gaziyabad.</li>
                    <li style="margin-bottom: 8px;">🌍 <strong>Geographic Focus:</strong> Serving India (Delhi, Haryana, UP, Punjab).</li>
                    <li style="margin-bottom: 0;">📅 <strong>Data Accuracy:</strong> 100% verified historical charts & daily records.</li>
                </ul>
            </div>
            <p>Why choose <strong>rahusatta.com</strong>? Unlike generic result sites, we focus on a data-first approach. Our servers are synchronized with official market announcers to ensure that when you search for "rahusatta result", you get the winning numbers the very second they are released. Our platform is mobile-optimized and designed for low-latency performance.</p>
        </div>
    </section>

    <section class="seo-content">
        <div class="container">
            <article id="about-rahu-satta">
                <h2>Rahu Satta - Fastest Satta King & Satta Matka Results</h2>
                <p>Welcome to <strong>Rahu Satta (rahusatta.com)</strong>, your most trusted, reliable, and absolutely fastest source for live satta results in India. Since our inception, we have been providing real-time, lightning-fast updates for <strong>Rahu Satta</strong> and an array of other major Indian satta markets. If you are a daily player, enthusiast, or data analyst, getting instant access to Desawar, Gali, Faridabad, Gaziyabad, and local city results is critical. We guarantee that when the clock strikes the release time, our platform will be the first to proudly present the numbers directly on your screens without needing a page refresh.</p>
                
                <h3>Live Rahu Satta Results Today - <?php echo $currentDate; ?></h3>
                <p>Check today's live <strong>Rahu Satta result</strong> for all major games. Our resilient platform dynamically updates results in real-time, leveraging modern API technology to ensure you receive the fastest and most accurate numbers. Whether you are actively looking for the highly-anticipated <strong>Desawar satta</strong> morning results, the crucial <strong>Gali satta result</strong> at night, the evening <strong>Faridabad satta</strong>, or the peak-time <strong>Gaziyabad satta king</strong> numbers, Rahu Satta officially has you comprehensively covered. You will never have to wander through countless unreliable portals again.</p>

                <h3>About Rahu Satta Official Platform - rahusatta.com</h3>
                <p><strong>Rahu Satta</strong> is hailed as the premier destination and global hub for all satta enthusiasts. Beyond simply showing numbers, we provide dedicated charts, historical archives, and in-depth data for reliable predictions. Our platform ensures genuine and verified results that strictly match official sources, leaving no room for discrepancies.</p>
                <ul>
                    <li><strong>Rahu Satta King</strong> - The royal and undisputed king of reliable live results in the modern era.</li>
                    <li><strong>Fast Satta Updates</strong> - Lightning-fast result pushing via real-time WebSocket technologies.</li>
                    <li><strong>Satta Matka Charts</strong> - Historic chronological charts designed for extremely deep statistical analysis.</li>
                    <li><strong>Local Satta Results</strong> - Connecting local, grassroots markets to a massive global audience of users.</li>
                </ul>

                <h3>Complete Rahu Satta Chart <?php echo $currentYear; ?></h3>
                <p>View the full and incredibly comprehensive <strong>rahu satta chart</strong> featuring a highly responsive, masterfully structured monthly calendar view. Our uniquely chronological chart tracks exact timings and winning numbers perfectly side-by-side. By allowing easy pattern recognition, historical data analysis becomes effortless for seasoned statisticians.</p>
                <ul>
                    <li><strong>Desawar Satta</strong> - The legendary morning results updating accurately at 5:00 AM.</li>
                    <li><strong>Gali Satta</strong> - Highly awaited evening results posting precisely at 8:00 PM.</li>
                    <li><strong>Faridabad Satta</strong> - Consistent twilight results publishing at 6:30 PM.</li>
                    <li><strong>Gaziyabad Satta</strong> - Prime time entertainment results at exactly 7:00 PM.</li>
                    <li><strong>Delhi Darbar</strong> - The concluding late-night results releasing at 9:00 PM.</li>
                </ul>
            </article>

            <article id="satta-guide">
                <h3>What is Satta Matka and Rahu Satta?</h3>
                <p>Satta Matka, which later evolved into many forms including Rahu Satta, has a rich and vibrant history within India. It originated as a system of wagering on the opening and closing rates of cotton transmitted from the New York Cotton Exchange to the Bombay Cotton Exchange. Today, it has transitioned into a massively popular numbers-based lottery game. Players from all walks of life attempt to select the correct sequence of numbers ranging from 00 to 99 in order to secure a victory.</p>
                <p>Rahu Satta fundamentally operates on probability, mathematics, and a slice of luck. Enthusiasts spend hours formulating complex charts to uncover repeating sequences. Utilizing the historical logs available exclusively on rahusatta.com allows participants to back-test their theories with accurate, unbroken data spanning multiple years.</p>

                <h3>How to Check the Latest Results on Our Site?</h3>
                <p>We designed our interface to be incredibly straightforward, catering to both novices and veterans alike. Upon visiting our homepage, the top marquee continuously displays the most recent updates on a rolling basis. Immediately beneath that, our live grid automatically synchronizes the day's results based securely on your specific time zone and active market schedules.</p>
                <p>If a specific result is pending, a clear "WAIT" status accompanied by the scheduled release time will be displayed. The entire website is optimized to load under half a second, ensuring a flawless, stutter-free experience even on 2G and 3G mobile networks. Mobile optimization, ease of use, and visual accessibility form the absolute core pillars of our technical architecture.</p>

                <h3>Why Choose Our Analytics Platform?</h3>
                <ul>
                    <li>✅ <strong>Fastest Results Market-Wide</strong> - Real-time live updates injected directly on your screen without manual refreshing.</li>
                    <li>✅ <strong>Accurate, Unadulterated Data</strong> - 100% verified result pipelines continuously cross-checked with offline administrative authorities.</li>
                    <li>✅ <strong>Advanced Calendar Chart</strong> - An easy-to-read, beautifully formatted monthly dynamic chart highlighting active trends.</li>
                    <li>✅ <strong>Mobile Responsive Design</strong> - Fully optimized, fluid layouts constructed exclusively for seamless smartphone and tablet viewing.</li>
                    <li>✅ <strong>Immutable Historical Records</strong> - Complete deep archive of past records that you can trust indefinitely.</li>
                    <li>✅ <strong>100% Free Access Forever</strong> - No hidden registration gateways or premium paywalls ever required to view public records.</li>
                </ul>

                <h3>Important Notice & Legal Disclaimer</h3>
                <p>The Rahu Satta Official Portal (rahusatta.com) firmly provides satta results strictly for informational, educational, and pure entertainment purposes only. We proudly display historical statistical data and probability tracking algorithms but do not promote, condone, or encourage real-money gambling, unauthorized lotteries, or any illicit betting activities entirely. Please independently verify your local native laws, municipal jurisdictions, and regional guidelines regarding satta matka and public gambling before actively participating or utilizing any data found herein.</p>
            </article>
        </div>
    </section>

    <!-- Visual FAQ Section -->
    <section class="faq-section" id="faqs">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">What is Rahu Satta Official? <span class="faq-toggle">+</span></div>
                    <div class="faq-answer">
                        Rahu Satta is India's most trusted platform for live Satta results. We provide lightning-fast updates for Rahu Satta, Gali, Desawar, Faridabad, and Gaziyabad markets directly on our official website.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Are the results updated in real-time? <span class="faq-toggle">+</span></div>
                    <div class="faq-answer">
                        Yes! Our system is connected directly to market sources, ensuring that results are posted the very second they are announced. You don't even need to refresh the page.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">How to check historical Rahu Satta charts? <span class="faq-toggle">+</span></div>
                    <div class="faq-answer">
                        Simply scroll down to our "Satta King Calendar Chart" section, select the desired month and year, and click "Load". Our archive contains years of accurate historical data.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">Is checking results on Rahu Satta free? <span class="faq-toggle">+</span></div>
                    <div class="faq-answer">
                        Absolutely. Rahu Satta Official is a free informational portal. We never charge users to check results, view charts, or access our winning tips blog.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Store cities with their result times from PHP
        const cities = <?php echo json_encode($cities); ?>;
        const cityResultTimes = {}; // Store city result times from database

        // Initialize city result times from PHP data
        cities.forEach(city => {
            if(city.result_time) {
                cityResultTimes[city.id] = city.result_time;
            }
        });

        function getMonthName(monthNum) {
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                          'July', 'August', 'September', 'October', 'November', 'December'];
            return months[parseInt(monthNum) - 1];
        }

        function getMonthAbbr(monthNum) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                          'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return months[parseInt(monthNum) - 1];
        }

        function getDaysInMonth(year, month) {
            return new Date(year, month, 0).getDate();
        }

        function formatTime12Hour(timeString) {
            if(!timeString) return '';
            const [hours, minutes] = timeString.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour % 12 || 12;
            return `${displayHour}:${minutes} ${ampm}`;
        }

        function isTimePassed(timeString) {
            if(!timeString) return false;
            
            const now = new Date();
            const [hours, minutes] = timeString.split(':');
            const releaseTime = new Date();
            releaseTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            
            return now >= releaseTime;
        }

        async function loadTodaysResults() {
            try {
                const todaysGrid = document.getElementById('todaysGrid');
                if (!todaysGrid) return;

                let html = '';
                const today = new Date().toISOString().split('T')[0];
                const currentYear = new Date().getFullYear();
                const currentMonth = String(new Date().getMonth() + 1).padStart(2, '0');

                for(let city of cities) {
                    try {
                        const response = await fetch(`get_history.php?city_id=${city.id}&year=${currentYear}&month=${currentMonth}&t=${Date.now()}`);
                        const data = await response.json();

                        let cardHtml = `
                            <div class="today-card">
                                <div class="today-city-name">${city.city_name}</div>
                        `;

                        // Get city result time from stored data or API response
                        let cityResultTime = cityResultTimes[city.id] || city.result_time || '--:--';
                        
                        // Update from API if available
                        if(data.success && data.city && data.city.result_time) {
                            cityResultTimes[city.id] = data.city.result_time;
                            cityResultTime = data.city.result_time;
                        }

                        if(data.success && data.results && data.results.length > 0) {
                            const todayResult = data.results.find(r => r.result_date === today);

                            // Check if result exists AND if current time has passed the release time
                            if(todayResult && todayResult.result_number && isTimePassed(todayResult.result_time || cityResultTime)) {
                                // Result is released AND time has passed - show result
                                const actualResultTime = todayResult.result_time || cityResultTime;
                                cardHtml += `
                                    <div class="result-status status-released">✓ LIVE</div>
                                    <div class="today-result-number">${todayResult.result_number}</div>
                                    <div class="today-time">${formatTime12Hour(actualResultTime)}</div>
                                `;
                            } else {
                                // Result is pending or time hasn't passed - show wait
                                cardHtml += `
                                    <div class="result-status status-pending">⏳ WAIT</div>
                                    <div class="today-result-number pending">--</div>
                                    <div class="today-time">${formatTime12Hour(cityResultTime)}</div>
                                `;
                            }
                        } else {
                            // No data - show expected result time from cities table
                            cardHtml += `
                                <div class="result-status status-pending">⏳ WAIT</div>
                                <div class="today-result-number pending">--</div>
                                <div class="today-time">${formatTime12Hour(cityResultTime)}</div>
                            `;
                        }

                        cardHtml += `</div>`;
                        html += cardHtml;
                    } catch(error) {
                        console.error(`Error loading today's result for city ${city.id}:`, error);
                    }
                }

                todaysGrid.innerHTML = html;

            } catch(error) {
                console.error('Error loading today\'s results:', error);
            }
        }

        async function loadCalendarData() {
            const year = document.getElementById('yearFilter').value;
            const month = document.getElementById('monthFilter').value;
            
            const loadingIndicator = document.getElementById('loadingIndicator');
            loadingIndicator.classList.add('active');

            try {
                const allResults = {};
                
                for(let city of cities) {
                    try {
                        const response = await fetch(`get_history.php?city_id=${city.id}&year=${year}&month=${month}`);
                        const data = await response.json();
                        
                        if(data.success && data.results) {
                            allResults[city.id] = data.results;
                            
                            // Store city result time if not already stored
                            if(data.city && data.city.result_time && !cityResultTimes[city.id]) {
                                cityResultTimes[city.id] = data.city.result_time;
                            }
                        } else {
                            allResults[city.id] = [];
                        }
                    } catch(error) {
                        console.error(`Error fetching data for city ${city.id}:`, error);
                        allResults[city.id] = [];
                    }
                }

                displayCalendar(year, month, allResults);
            } finally {
                loadingIndicator.classList.remove('active');
            }
        }

        function shouldShowResult(resultDate, resultTime, cityResultTime) {
            // Always show results from past dates
            const today = new Date().toISOString().split('T')[0];
            if(resultDate < today) {
                return true;
            }
            
            // For today's date, check if time has passed
            if(resultDate === today) {
                const timeToCheck = resultTime || cityResultTime;
                return isTimePassed(timeToCheck);
            }
            
            // Don't show results from future dates
            return false;
        }

        function displayCalendar(year, month, allResults) {
            const monthAbbr = getMonthAbbr(month);
            const daysInMonth = getDaysInMonth(year, month);

            const titleEl = document.getElementById('monthYearTitle');
            if (titleEl) titleEl.textContent = `${monthAbbr} ${year}`;

            const resultsDataMap = {}; // Store full result data including time
            
            for(let cityId in allResults) {
                resultsDataMap[cityId] = {};
                allResults[cityId].forEach(result => {
                    const date = new Date(result.result_date);
                    const day = date.getDate();
                    resultsDataMap[cityId][day] = {
                        number: result.result_number,
                        time: result.result_time,
                        date: result.result_date
                    };
                });
            }

            let html = '<table class="calendar-table"><thead><tr><th class="date-cell">Date</th>';
            cities.forEach(city => {
                html += `<th>${city.city_name}</th>`;
            });
            html += '</tr></thead><tbody>';

            for(let day = 1; day <= daysInMonth; day++) {
                html += `<tr><td class="date-cell">${day}</td>`;
                
                cities.forEach(city => {
                    const resultData = resultsDataMap[city.id]?.[day];
                    const cityResultTime = cityResultTimes[city.id] || city.result_time;
                    
                    if(resultData && shouldShowResult(resultData.date, resultData.time, cityResultTime)) {
                        // Show result only if conditions are met
                        html += `<td><span class="result-value">${resultData.number}</span></td>`;
                    } else {
                        // Hide result if time hasn't passed or no result exists
                        html += `<td><span class="no-result">--</span></td>`;
                    }
                });
                
                html += '</tr>';
            }

            html += '</tbody></table>';
            const container = document.getElementById('calendarContainer');
            if (container) container.innerHTML = html;
        }

        // Initialize everything when DOM is ready
        function initializeApp() {
            // Load initial data
            loadTodaysResults();
            loadCalendarData();
            
            // Auto-refresh today's results every 2 minutes
            setInterval(function() {
                loadTodaysResults();
            }, 120000);

            // FAQ Toggle Script
            const faqItems = document.querySelectorAll('.faq-item');
            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                if (question) {
                    question.addEventListener('click', (e) => {
                        e.preventDefault();
                        item.classList.toggle('active');
                    });
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeApp);
        } else {
            initializeApp();
        }
    </script>
<?php include 'includes/footer.php'; ?>
