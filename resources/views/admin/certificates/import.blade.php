<x-app-layout title="Import Certificates from Excel">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('admin.certificates.index') }}" class="hover:text-ddu-blue">Certificates</a>
            <span>›</span>
            <span class="text-ddu-dark font-medium">Import from Excel</span>
        </div>

        <h1 class="font-serif text-3xl font-bold text-ddu-dark mb-2">📊 Import Certificates from Excel</h1>
        <p class="text-gray-500 mb-8">Upload a CSV file with student data to generate certificates in bulk. Perfect for in-person courses.</p>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Import Form --}}
            <div class="bg-white rounded-xl border border-gray-200 p-8">
                <h2 class="font-serif text-xl font-bold text-ddu-dark mb-6">Upload CSV File</h2>

                <form method="POST" action="{{ route('admin.certificates.import') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-6">
                        {{-- Template Selection --}}
                        <div>
                            <label class="block text-sm font-bold text-ddu-dark mb-2">Certificate Template *</label>
                            <select name="template_id" required class="w-full rounded-lg border-gray-300 focus:border-ddu-blue focus:ring-ddu-blue text-sm">
                                <option value="">— Choose a template —</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" {{ old('template_id') == $template->id ? 'selected' : '' }}>
                                        {{ $template->name }} ({{ ucfirst($template->bg_style) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- File Upload --}}
                        <div>
                            <label class="block text-sm font-bold text-ddu-dark mb-2">CSV / Excel File *</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-ddu-blue transition-colors">
                                <input type="file" name="import_file" accept=".csv,.xlsx,.xls" required
                                       class="hidden" id="importFile" onchange="document.getElementById('fileName').textContent = this.files[0].name">
                                <label for="importFile" class="cursor-pointer">
                                    <div class="text-4xl mb-3">📁</div>
                                    <p class="text-sm text-gray-500" id="fileName">Click to select file or drag & drop</p>
                                    <p class="text-xs text-gray-400 mt-1">Supports .csv, .xlsx, .xls (max 5MB)</p>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mt-8 pt-6 border-t border-gray-100">
                        <button type="submit" class="bg-ddu-green text-white hover:bg-ddu-green/90 px-8 py-3 rounded-lg font-bold transition-all">
                            📥 Import & Generate
                        </button>
                        <a href="{{ route('admin.certificates.templates.gallery') }}" class="text-gray-500 hover:text-ddu-blue text-sm font-medium">Cancel</a>
                    </div>
                </form>
            </div>

            {{-- Template Info --}}
            <div class="space-y-6">
                {{-- Download Template --}}
                <div class="bg-ddu-blue-50 border border-ddu-blue/20 rounded-xl p-6">
                    <h3 class="font-bold text-ddu-blue mb-3">📥 Download Template</h3>
                    <p class="text-sm text-gray-600 mb-4">Download the CSV template with the correct column format. Fill in your student data and upload it.</p>
                    <a href="{{ route('admin.certificates.import.template') }}"
                       class="inline-block bg-ddu-blue text-white hover:bg-ddu-blue-dark px-6 py-2 rounded-lg font-bold text-sm transition-all">
                        📄 Download CSV Template
                    </a>
                </div>

                {{-- Column Format --}}
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-bold text-ddu-dark mb-3">📋 CSV Format Guide</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs border-collapse">
                            <thead>
                                <tr class="bg-gray-50">
                                    <th class="border border-gray-200 px-3 py-2 text-left font-bold text-ddu-dark">Column</th>
                                    <th class="border border-gray-200 px-3 py-2 text-left font-bold text-ddu-dark">Required</th>
                                    <th class="border border-gray-200 px-3 py-2 text-left font-bold text-ddu-dark">Example</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td class="border border-gray-200 px-3 py-2 font-medium">Student Name</td><td class="border border-gray-200 px-3 py-2 text-ddu-green font-bold">✓</td><td class="border border-gray-200 px-3 py-2">Abebe Kebede</td></tr>
                                <tr class="bg-gray-50"><td class="border border-gray-200 px-3 py-2 font-medium">Student Email</td><td class="border border-gray-200 px-3 py-2 text-ddu-green font-bold">✓</td><td class="border border-gray-200 px-3 py-2">abebe@example.com</td></tr>
                                <tr><td class="border border-gray-200 px-3 py-2 font-medium">Course Title</td><td class="border border-gray-200 px-3 py-2 text-ddu-green font-bold">✓</td><td class="border border-gray-200 px-3 py-2">Web Dev Bootcamp</td></tr>
                                <tr class="bg-gray-50"><td class="border border-gray-200 px-3 py-2 font-medium">Final Score (0-100)</td><td class="border border-gray-200 px-3 py-2 text-ddu-green font-bold">✓</td><td class="border border-gray-200 px-3 py-2">85</td></tr>
                                <tr><td class="border border-gray-200 px-3 py-2 font-medium">Lessons Completed</td><td class="border border-gray-200 px-3 py-2 text-ddu-green font-bold">✓</td><td class="border border-gray-200 px-3 py-2">8</td></tr>
                                <tr class="bg-gray-50"><td class="border border-gray-200 px-3 py-2 font-medium">Total Lessons</td><td class="border border-gray-200 px-3 py-2 text-gray-400">optional</td><td class="border border-gray-200 px-3 py-2">10</td></tr>
                                <tr><td class="border border-gray-200 px-3 py-2 font-medium">Issued Date</td><td class="border border-gray-200 px-3 py-2 text-gray-400">optional</td><td class="border border-gray-200 px-3 py-2">2025-08-15</td></tr>
                                <tr class="bg-gray-50"><td class="border border-gray-200 px-3 py-2 font-medium">Certificate # (optional)</td><td class="border border-gray-200 px-3 py-2 text-gray-400">optional</td><td class="border border-gray-200 px-3 py-2">DDU-BC-2025-ABC123</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-6">
                    <h3 class="font-bold text-amber-700 mb-2">📝 Important Notes</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• If a student email doesn't exist, a new student account is created with password: <code class="bg-white px-1 rounded">password</code></li>
                        <li>• Course name matching is fuzzy — "Web Dev" will match "Web Development Bootcamp"</li>
                        <li>• Duplicate certificates for the same student + course are automatically skipped</li>
                        <li>• Each certificate gets a unique QR code for verification</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
