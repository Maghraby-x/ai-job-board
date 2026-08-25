<label>Job Title</label>
<input type="text" name="title" value="{{ old('title', $job->title ?? '') }}" placeholder="e.g. Backend Developer" required>
<label>Description</label>
<textarea name="description" rows="5" placeholder="Describe the role and responsibilities..." required>{{ old('description', $job->description ?? '') }}</textarea>
<label>Required Skills</label>
<input type="text" name="required_skills" value="{{ old('required_skills', $job->required_skills ?? '') }}" placeholder="PHP, Laravel, MySQL" required>
<label>Category</label>
<select name="category_id"><option value="">Uncategorized</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id', $job->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>@endforeach</select>
<label>Location</label>
<input type="text" name="location" value="{{ old('location', $job->location ?? '') }}" placeholder="e.g. Cairo" required>
<label>Work Type</label>
<select name="work_type" required>@foreach(['Remote','On-site','Hybrid'] as $type)<option value="{{ $type }}" @selected(old('work_type', $job->work_type ?? '') == $type)>{{ $type }}</option>@endforeach</select>
<label>Salary</label>
<input type="number" step="0.01" name="salary" value="{{ old('salary', $job->salary ?? '') }}" placeholder="e.g. 15000">
<label>Application Deadline</label>
<input type="date" name="application_deadline" value="{{ old('application_deadline', isset($job) ? $job->application_deadline->format('Y-m-d') : '') }}" required>
