<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarCompany;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CarModelController extends Controller
{
    /**
     * Display car models management page.
     */
    public function index(): Response
    {
        $companies = CarCompany::orderBy('name')->get(['id', 'name']);
        
        return Inertia::render('admin/CarModels/Manage', [
            'companies' => $companies,
        ]);
    }

    /**
     * Store a single car model.
     */
    public function store(Request $request)
    {
        $request->validate([
            'car_company_id' => ['required', 'exists:car_companies,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $company = CarCompany::findOrFail($request->car_company_id);
        
        CarModel::create([
            'car_company_id' => $company->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'status' => true,
        ]);

        return back()->with('success', 'Car model added successfully.');
    }

    /**
     * Get models for a specific company.
     */
    public function search(Request $request)
    {
        $request->validate(['car_company_id' => ['required', 'exists:car_companies,id']]);
        
        $company = CarCompany::findOrFail($request->car_company_id);
        $models = CarModel::where('car_company_id', $company->id)
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'status']);

        return response()->json(['models' => $models, 'company' => $company]);
    }

    /**
     * Update a car model.
     */
    public function update(Request $request, CarModel $carModel)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $carModel->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a car model.
     */
    public function destroy(CarModel $carModel)
    {
        $carModel->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Import car models from CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'car_company_id' => ['required', 'exists:car_companies,id'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $company = CarCompany::findOrFail($request->car_company_id);
        $file = $request->file('file');
        
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle); // Skip header if desired, or verify it
        
        $imported = 0;
        $errors = [];
        $row = 1;

        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            $row++;
            // Assuming CSV format: name
            $name = isset($data[0]) ? trim($data[0]) : null;

            if (empty($name)) {
                continue;
            }

            try {
                CarModel::create([
                    'car_company_id' => $company->id,
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'status' => true,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row {$row}: {$e->getMessage()}";
            }
        }
        
        fclose($handle);

        $message = "Imported {$imported} models successfully.";
        if (count($errors) > 0) {
            $message .= ' ' . count($errors) . ' errors occurred.';
        }

        return back()->with('success', $message)->with('import_errors', $errors);
    }
    
    /**
     * Download sample CSV.
     */
    public function downloadSample()
    {
        $content = "model_name\nWagon\nHatchback\n";
        $filename = 'car_models_import_sample.csv';

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
