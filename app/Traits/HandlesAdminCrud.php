<?php
namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

trait HandlesAdminCrud
{
    /**
     * Resolve the model class from the route name.
     * E.g., admin.programs.index => App\Models\Program
     */
    protected function getModel($routeName)
    {
        // Extract the resource name (e.g., 'programs' from 'admin.programs.index')
        $parts = explode('.', $routeName);
        $resource = $parts[1]; 
        
        // Convert to singular studly case (e.g., 'programs' -> 'Program')
        $modelName = Str::studly(Str::singular($resource));
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            abort(404, "Model {$modelClass} not found.");
        }

        return new $modelClass;
    }

    /**
     * Generic Image Upload
     */
    protected function uploadImage($file, $folder = 'uploads')
    {
        $name = uniqid() . '.' . $file->getClientOriginalExtension();
        $img = Image::make($file)->resize(1600, null, fn($c) => $c->aspectRatio()->upsize());
        $img->save(storage_path("app/public/{$folder}/{$name}"));
        return "{$folder}/{$name}";
    }

    /**
     * Generic Index
     */
    public function _index()
    {
        $model = $this->getModel(request()->route()->getName());
        $items = $model->orderBy('id', 'desc')->paginate(15);
        $resourceName = Str::plural(Str::kebab(class_basename($model))); // e.g., 'programs'

        return view("admin.content.index", [
            'items' => $items,
            'resource' => $resourceName,
            'title' => Str::plural(Str::headline(class_basename($model))),
        ]);
    }

    /**
     * Generic Show Form
     */
    public function _form($id = null)
    {
        $model = $this->getModel(request()->route()->getName());
        $item = $id ? $model->findOrFail($id) : $model;
        $resourceName = Str::plural(Str::kebab(class_basename($model)));

        return view("admin.content.form", [
            'item' => $item,
            'resource' => $resourceName,
            'title' => $id ? 'Edit ' . class_basename($model) : 'Create ' . class_basename($model),
        ]);
    }

    /**
     * Generic Save/Update
     */
    public function _save(Request $request, $id = null)
    {
        $model = $this->getModel($request->route()->getName());
        
        // Dynamically validate based on a method inside the controller
        $method = 'validate' . Str::studly(class_basename($model));
        $data = method_exists($this, $method) ? $this->$method($request) : $request->all();

        // Handle image uploads dynamically
        $imageField = $this->imageField ?? 'image'; // Default to 'image'
        if ($request->hasFile($imageField)) {
            $data[$imageField] = $this->uploadImage($request->file($imageField), Str::plural(Str::kebab(class_basename($model))));
        }

        if ($id) {
            $item = $model->findOrFail($id);
            if ($request->hasFile($imageField) && $item->$imageField) {
                Storage::disk('public')->delete($item->$imageField);
            }
            $item->update($data);
        } else {
            $model->create($data);
        }

        return redirect()->route("admin.content.index", Str::plural(Str::kebab(class_basename($model))))
            ->with('success', 'Record saved successfully.');
    }

    /**
     * Generic Delete
     */
    public function _destroy($id)
    {
        $model = $this->getModel(request()->route()->getName());
        $item = $model->findOrFail($id);
        
        $imageField = $this->imageField ?? 'image';
        if ($item->$imageField) {
            Storage::disk('public')->delete($item->$imageField);
        }
        
        $item->delete();
        return back()->with('success', 'Record deleted.');
    }
}