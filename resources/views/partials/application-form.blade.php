{{-- This is a reusable snippet for application form fields --}}

<div class="mb-3">
    <label for="company_name" class="form-label">Company Name</label>
    <input type="text" class="form-control" name="company_name" placeholder="e.g., Google" required>
</div>

<div class="mb-3">
    <label for="job_title" class="form-label">Job Title</label>
    <input type="text" class="form-control" name="job_title" placeholder="e.g., Software Engineer" required>
</div>

<div class="mb-3">
    <label for="application_date" class="form-label">Application Date</label>
    <input type="date" class="form-control" name="application_date" required>
</div>

<div class="mb-3">
    <label for="location" class="form-label">Location</label>
    <input type="text" class="form-control" name="location" placeholder="e.g., Manila, Philippines">
</div>

<div class="mb-3">
    <label for="notes" class="form-label">Notes</label>
    <textarea class="form-control" name="notes" rows="3"></textarea>
</div>
<div class="mb-3">
    <input type="submit" value="Submit Application" class="btn btn-primary">
</div>