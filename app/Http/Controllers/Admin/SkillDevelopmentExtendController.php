<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SkillDevelopmentFaq;
use App\Models\SkillDevelopmentDiscussion;
use App\Models\SkillDevelopmentDocuments;
use App\Models\SkillDevelopmentCourse; 
use App\Models\LanguageTrainingDocuments; 
use App\DataTables\SkillDevelopmentFaqDataTable;
use App\DataTables\SkillDevelopmentDiscussionDataTable;
use App\DataTables\SkillDevelopmentDocumentsDataTable;
use Brian2694\Toastr\Facades\Toastr;


class SkillDevelopmentExtendController extends Controller
{

    public function index(SkillDevelopmentFaqDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.skill_development_faq.index');
    }

    public function create()
    {
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_faq.create', compact('skills'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'faq_title'       => 'required|string|max:255',
            'faq_description' => 'nullable|string',
            'skill_id'        => 'required|array', 
        ]);


        SkillDevelopmentFaq::create([
            'faq_title'       => $request->faq_title,
            'faq_description' => $request->faq_description,
            'skill_id'        => json_encode($request->skill_id), 
        ]);

        return response()->json([
                'success' => __('FAQ created successfully'),
                'route'   => route('skill-faqs.index'),
        ]);
    }


    
    public function edit($id)
    {
        $faq = SkillDevelopmentFaq::findOrFail($id);
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_faq.edit', compact('faq', 'skills'));
    }

    /**
     * Update the specified FAQ in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'faq_title'       => 'required|string|max:255',
            'faq_description' => 'nullable|string',
            'skill_id'        => 'required|array', 
        ]);

        $faq = SkillDevelopmentFaq::findOrFail($id);
        $faq->update([
            'faq_title'       => $request->faq_title,
            'faq_description' => $request->faq_description,
            'skill_id'        => json_encode($request->skill_id), 
        ]);

        return response()->json([
                'success' => __('FAQ Updated successfully'),
                'route'   => route('skill-faqs.index'),
        ]);
    }

    /**
     * Remove the specified FAQ from storage.
     */
    public function destroy($id)
    {
        $faq = SkillDevelopmentFaq::findOrFail($id);
        $faq->delete();

        return response()->json([
                'success' => __('FAQ deleted successfully'),
                'route'   => route('skill-faqs.index'),
        ]);
    }

    public function discussion_index(SkillDevelopmentDiscussionDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.skill_development_discussion.index');
    }

    public function discussion_create()
    {
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_discussion.create', compact('skills'));
    }

    public function discussion_store(Request $request)
    {
        $request->validate([
            'question'       => 'required|string|max:255',
            'answer' => 'nullable|string',
            'skill_id'        => 'required|array', 
        ]);

        SkillDevelopmentDiscussion::create([
            'question'       => $request->question,
            'answer' => $request->answer,
            'skill_id'        => json_encode($request->skill_id), 
        ]);

        return response()->json([
                'success' => __('Discussion created successfully'),
                'route'   => route('skill-discussion.index'),
        ]);
    }

    public function discussion_edit($id)
    {
        $discussion = SkillDevelopmentDiscussion::findOrFail($id);
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_discussion.edit', compact('discussion', 'skills'));
    }


    public function discussion_update(Request $request, $id)
    {
        $request->validate([
            'question'       => 'required|string|max:255',
            'answer'         => 'nullable|string',
            'skill_id'       => 'required|array', 
        ]);
        
        $discussion = SkillDevelopmentDiscussion::findOrFail($id);
        $discussion->update([
            'question'       => $request->question,
            'answer'         => $request->answer,
            'skill_id'       => json_encode($request->skill_id), 
        ]);

        return response()->json([
                'success' => __('Discussion Updated successfully'),
                'route'   => route('skill-discussion.index'),
        ]);
    }

    public function discussion_destroy($id)
    {
        $discussion = SkillDevelopmentDiscussion::findOrFail($id);
        $discussion->delete();

        return response()->json([
                'success' => __('Discussion deleted successfully'),
                'route'   => route('skill-discussion.index'),
        ]);
    }

    public function skill_documents(SkillDevelopmentDocumentsDataTable $dataTable)
    {
        return $dataTable->render('backend.admin.skill_development_documents.index');
    }

    public function documents_create()
    {
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_documents.create', compact('skills'));
    }

    public function documents_store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description'         => 'nullable|string',
            'skill_id'       => 'required|array', 
            'document'    => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        $uploadPath = public_path('admin/skill-development-documents');

        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $file = $request->file('document');
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move($uploadPath, $fileName);

        SkillDevelopmentDocuments::create([
            'title'       => $request->title,
            'description' => $request->description,
            'skill_id'    => json_encode($request->skill_id), 
            'documents'    => 'admin/skill-development-documents/' . $fileName,
        ]);

        return response()->json([
                'success' => __('Documents created successfully'),
                'route'   => route('skill-documents.index'),
        ]);
    }

    public function documents_edit($id)
    {
        $documents = SkillDevelopmentDocuments::findOrFail($id);
        $skills = SkillDevelopmentCourse::all();
        return view('backend.admin.skill_development_documents.edit', compact('documents', 'skills'));
    }


    public function documents_update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'skill_id'    => 'required|array',
            'document'    => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png|max:2048',
        ]);

        $documents = SkillDevelopmentDocuments::findOrFail($id);

        // Prepare data
        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'skill_id'    => json_encode($request->skill_id),
        ];

        // Handle file upload if new document provided
        if ($request->hasFile('document')) {
            $uploadPath = public_path('admin/skill-development-documents');

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            // Delete old file if exists
            if (!empty($documents->documents) && file_exists(public_path($documents->documents))) {
                @unlink(public_path($documents->documents));
            }

            $file = $request->file('document');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $fileName);

            $data['documents'] = 'admin/skill-development-documents/' . $fileName;
        }

        // Update record
        $documents->update($data);

        return response()->json([
            'success' => __('Documents updated successfully'),
            'route'   => route('skill-documents.index'),
        ]);
    }


    public function documents_destroy($id)
    {
        $documents = SkillDevelopmentDocuments::findOrFail($id);
        $documents->delete();

        return response()->json([
                'success' => __('Documents deleted successfully'),
                'route'   => route('skill-documents.index'),
        ]);
    }

    /* training documents */
    public function training_documents()
    {
        $documents = LanguageTrainingDocuments::latest()->get();
        return view('backend.admin.training_documents.index', compact('documents'));
    }

    public function training_documents_upload()
    {
        return view('backend.admin.training_documents.create');
    }

    public function training_documents_store(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:2048',
        ]);

        $uploadPath = public_path('admin/training-documents');
        
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $file = $request->file('document');
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $fileName);

        LanguageTrainingDocuments::create([
            'title'       => 'Training Document',  
            'description' => 'Uploaded training material', 
            'documents'   => 'public/admin/training-documents/' . $fileName,
        ]);

        Toastr::success(__('Document uploaded successfully'));

        return redirect()->back()->with('success', 'Document uploaded successfully!');
    }

    public function training_documents_destroy($id)
    {
        $doc = LanguageTrainingDocuments::findOrFail($id);
        if (file_exists(public_path($doc->documents))) {
            unlink(public_path($doc->documents)); // delete file
        }
        $doc->delete();

        Toastr::success(__('Document deleted successfully'));
        return redirect()->back()->with('success', 'Document deleted successfully!');
    }


    
}
