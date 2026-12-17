<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Permission;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $attributes = [

            'test_managements' => [
                'index'  => 'test.index',
                'create' => 'test.create',
                'edit'   => 'test.edit',
                'update' => 'test.update',
                'delete' => 'test.delete',
            ],

            'category_test_managements' => [
                'index'  => 'category-test.index',
                'create' => 'category-test.create',
                'edit'   => 'category-test.edit',
                'update' => 'category-test.update',
                'delete' => 'category-test.delete',
            ],

            'do_test' => [
                'index'              => 'manage-test.index',
                'create'             => 'manage-test.create',
                'update'             => 'manage-test.update',
                'delete'             => 'manage-test.delete',
                'category_index'     => 'manage-test-category.index',
                'category_create'    => 'manage-test-category.create',
                'category_edit'      => 'manage-test-category.edit',
                'category_update'    => 'manage-test-category.update',
                'category_delete'    => 'manage-test-category.delete',
            ],

            'do_test_question_bank' => [
                'manage_categories_index'  => 'manage-categories.index',
                'manage_categories_create' => 'manage-categories.create',
                'manage_categories_edit'   => 'manage-categories.edit',
                'manage_categories_delete' => 'manage-categories.delete',

                'technologies_index'  => 'technologies.index',
                'technologies_create' => 'technologies.create',
                'technologies_edit'   => 'technologies.edit',
                'technologies_update' => 'technologies.update',
                'technologies_delete' => 'technologies.delete',

                'manage_questions_index'  => 'manage-questions.index',
                'manage_questions_create' => 'manage-questions.create',
                'manage_questions_update' => 'manage-questions.update',
                'manage_questions_delete' => 'manage-questions.delete',

                'manage_question_options_index'  => 'manage-question-options.index',
                'manage_question_options_create' => 'manage-question-options.create',
                'manage_question_options_edit'   => 'manage-question-options.edit',
                'manage_question_options_update' => 'manage-question-options.update',
                'manage_question_options_delete' => 'manage-question-options.delete',
            ],

            'qna_management' => [
                'qandanswer_index'  => 'qandanswer.index',
                'qandanswer_create' => 'qandanswer.create',
                'qandanswer_edit'   => 'qandanswer.edit',
                'qandanswer_update' => 'qandanswer.update',
                'qandanswer_delete' => 'qandanswer.delete',

                'topic_index'  => 'topic.index',
                'topic_create' => 'topic.create',
                'topic_edit'   => 'topic.edit',
                'topic_update' => 'topic.update',
                'topic_delete' => 'topic.delete',
            ],

            'tution_classes_management' => [
                'lecture_index'  => 'lecture.index',
                'lecture_create' => 'lecture.create',
                'lecture_edit'   => 'lecture.edit',
                'lecture_update' => 'lecture.update',
                'lecture_delete' => 'lecture.delete',
                'live_classes_index'   => 'live-tutuion-classes.index',
                'booked_classes_index' => 'booked-tution-classes.index',
            ],

            'student_query' => [
                'delete' => 'student-queries.delete',
            ],

            'company' => [
                'index'  => 'company.index',
                'create' => 'company.create',
                'edit'   => 'company.edit',
                'update' => 'company.update',
                'delete' => 'company.delete',
            ],

            'job_managements' => [
                'index'             => 'jobs.index',
                'create'            => 'jobs.create',
                'edit'              => 'jobs.edit',
                'update'            => 'jobs.update',
                'delete'            => 'jobs.delete',
                'all_user_job_list' => 'all-user-job-list.index',
            ],

            'achieve_360' => [
                'classes_subject_index'  => 'classes-subject.index',
                'classes_subject_edit'   => 'classes-subject.edit',
                'classes_subject_update' => 'classes-subject.update',
                'classes_subject_delete' => 'classes-subject.delete',
                'pre_recorded_lecture'   => 'pre-recorded-lecture.index',
                'language_training'      => 'language-training.index',
                'expert_guide'           => 'expert-guide.index',
            ],

            'career_360' => [
                'resume_index'  => 'resume.index',
                'resume_create' => 'resume.create',
                'resume_edit'   => 'resume.edit',
                'resume_delete' => 'resume.delete',

                'skill_development_create' => 'skill-development.create',
                'skill_development_update' => 'skill-development.update',
                'skill_development_delete' => 'skill-development.delete',

                'language_training_index'  => 'language-training.index',
                'language_training_edit'   => 'language-training.edit',
                'language_training_update' => 'language-training.update',
                'language_training_delete' => 'language-training.delete',
            ],

            'extend_360' => [
                'skill_faqs_index'  => 'skill-faqs.index',
                'skill_faqs_create' => 'skill-faqs.create',
                'skill_faqs_update' => 'skill-faqs.update',
                'skill_faqs_delete' => 'skill-faqs.delete',

                'skill_discussion_index'  => 'skill-discussion.index',
                'skill_discussion_create' => 'skill-discussion.create',
                'skill_discussion_update' => 'skill-discussion.update',
                'skill_discussion_delete' => 'skill-discussion.delete',

                'skill_documents_index'  => 'skill-documents.index',
                'skill_documents_create' => 'skill-documents.create',
                'skill_documents_update' => 'skill-documents.update',
                'skill_documents_delete' => 'skill-documents.delete',

                'training_documents' => 'training-documents.index',
            ],

            'resume_share_data' => [
                'index' => 'resume-share-details.index',
            ],

            'subscriptions' => [
                'index'  => 'subscriptions.index',
                'create' => 'subscriptions.create',
                'edit'   => 'subscriptions.edit',
                'update' => 'subscriptions.update',
                'delete' => 'subscriptions.delete',
            ],

            'user_managements' => [
                'index' => 'user-management.index',
            ],

            'expert_chat' => [
                'index' => 'expert-chat.index',
            ],

            'system_log' => [
                'index'  => 'system-log.index',
                'delete' => 'system-log.delete',
            ],

            'exam_management' => [
                'upcoming_exams_index'  => 'upcoming-exams.index',
                'upcoming_exams_create' => 'upcoming-exams.create',
                'upcoming_exams_edit'   => 'upcoming-exams.edit',
                'upcoming_exams_delete' => 'upcoming-exams.delete',

                'exams_category_index'  => 'exams-category.index',
                'exams_category_create' => 'exams-category.create',
                'exams_category_update' => 'exams-category.update',
                'exams_category_delete' => 'exams-category.delete',
            ],

            'manage_instructors' => [
                'create'  => 'instructors.create',
                'edit'    => 'instructors.edit',
                'update'  => 'instructors.update',
                'delete'  => 'instructors.delete',

                'expertise_index'  => 'expertise.index',
                'expertise_create' => 'expertise.create',
                'expertise_edit'   => 'expertise.edit',
                'expertise_update' => 'expertise.update',
                'expertise_delete' => 'expertise.delete',
            ],

            'manage_organizations' => [
                'index' => 'organizations.index',
            ],
        ];

        Permission::whereIn('attribute', array_keys($attributes))->delete();

        $admin_permission = [];

        foreach ($attributes as $key => $attribute) {
            $permission = new Permission;
            $permission->name      = str_replace('_', ' ', ucfirst($key));
            $permission->attribute = $key;
            $permission->keywords  = $attribute;
            $permission->save();

            foreach ($attribute as $permit) {
                $admin_permission[] = trim($permit);
            }
        }

        $user = User::first();
        if ($user) {
            $existing = is_array($user->permissions) ? $user->permissions : [];
            $user->permissions = array_values(array_unique(array_merge($existing, $admin_permission)));
            $user->save();
        }
    }


    public function down()
    {
        Permission::whereIn('attribute', [
            'test_managements',
            'category_test_managements',
            'do_test',
            'do_test_question_bank',
            'qna_management',
            'tution_classes_management',
            'student_query',
            'company',
            'job_managements',
            'achieve_360',
            'career_360',
            'extend_360',
            'resume_share_data',
            'subscriptions',
            'user_managements',
            'expert_chat',
            'system_log',
            'exam_management',
            'manage_instructors',
            'manage_organizations',
        ])->delete();
    }
};
