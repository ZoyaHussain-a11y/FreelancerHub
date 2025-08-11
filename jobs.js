// Initialize jobs page
document.addEventListener('DOMContentLoaded', function() {
    // Fetch and display job stats
    fetchJobStats();
    
    // Fetch and display job listings
    fetchJobs();
});

// Fetch job stats from job-listings.html
async function fetchJobStats() {
    try {
        const response = await fetch('job-listings.html');
        const html = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Count jobs
        const jobCount = doc.querySelectorAll('.job-card').length;
        
        // Update stats display
        const statsContainer = document.createElement('div');
        statsContainer.className = 'stats-container';
        
        const stats = [
            { title: 'Total Jobs', value: jobCount },
            { title: 'Active Jobs', value: jobCount }, // Assuming all jobs are active for now
            { title: 'Paused Jobs', value: 0 },
            { title: 'Archived Jobs', value: 0 }
        ];

        stats.forEach(stat => {
            const statElement = document.createElement('div');
            statElement.className = 'stat-card';
            statElement.innerHTML = `
                <div class="stat-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="stat-info">
                    <h3>${stat.title}</h3>
                    <p>${stat.value}</p>
                </div>
            `;
            statsContainer.appendChild(statElement);
        });

        // Add stats container to the page
        const jobsWrapper = document.querySelector('.jobs-wrapper');
        if (jobsWrapper) {
            jobsWrapper.insertBefore(statsContainer, jobsWrapper.firstChild);
        }
    } catch (error) {
        console.error('Error fetching job stats:', error);
    }
}

// Fetch and display job listings
async function fetchJobs() {
    try {
        const response = await fetch('job-listings.html');
        const html = await response.text();
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        const jobCards = doc.querySelectorAll('.job-card');
        const jobsList = document.querySelector('.jobs-list');
        
        if (jobsList) {
            jobCards.forEach(jobCard => {
                const jobItem = jobCard.cloneNode(true);
                jobItem.className = 'job-item';
                jobsList.appendChild(jobItem);
            });
        }
    } catch (error) {
        console.error('Error fetching jobs:', error);
    }
}

// Job filtering functionality
const searchInput = document.getElementById('job-search');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const jobs = document.querySelectorAll('.job-item');
        
        jobs.forEach(job => {
            const title = job.querySelector('.job-title')?.textContent?.toLowerCase() || '';
            const description = job.querySelector('.job-description')?.textContent?.toLowerCase() || '';
            const category = job.querySelector('.job-category')?.textContent?.toLowerCase() || '';
            const location = job.querySelector('.job-location')?.textContent?.toLowerCase() || '';
            
            const matches = [
                title.includes(searchTerm),
                description.includes(searchTerm),
                category.includes(searchTerm),
                location.includes(searchTerm)
            ];
            
            job.style.display = matches.some(match => match) ? 'block' : 'none';
        });
    });
}
