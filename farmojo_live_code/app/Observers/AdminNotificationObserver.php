<?php

namespace App\Observers;

use App\Models\AppUser;
use App\Models\TradehubInnerSubCategories;
use App\Models\AgriGuidePdf;
use App\Models\AgriGuideVideo;
use App\Models\AgriNews;
use App\Models\AgriSupportSubCategory;
use App\Models\CropEssential;
use App\Models\SubEvent;
use App\Models\WarehouseSubCategories;
use App\Models\AdminNotification;

class AdminNotificationObserver
{
    /**
     * Handle created event
     */
    public function created($model)
    {
        if ($model instanceof AppUser) {
            AdminNotification::create([
                'title' => 'New User Registered',
                'description' => 'User ' . $model->name . ' just registered.',
                'user_id' => $model->id,
                'type' => 'user',
                'link' => route('users.index'),
            ]);
        }

        if ($model instanceof TradehubInnerSubCategories && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New Tradehub Pending',
                'description' => 'Tradehub "' . $model->name .  '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'tradehub',
                'link' => route('tradehub-innersubcategories.index'),
            ]);
        }

        if ($model instanceof AgriGuidePdf && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New AgriGuide PDF Pending',
                'description' => 'A new Agri Guide PDF "' . $model->title . '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'agri_guide_pdf',
                'link' => route('agriguide-pdfs.index'),
            ]);
        }

        if ($model instanceof AgriGuideVideo && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New Agri Guide Video Pending',
                'description' => 'A new Agri Guide Video "' . $model->title . '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'agri_guide_video',
                'link' => route('agriguide-videos.index'),
            ]);
        }

        if ($model instanceof AgriNews && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New AgriNews Pending',
                'description' => 'Agri News "' . $model->title . '" has been published.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'agri_news',
                'link' => route('agri-news.index'),
            ]);
        }

        if ($model instanceof AgriSupportSubCategory && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New AgriSupport Pending',
                'description' => 'SubCategory "' . $model->title . '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'agri_support',
                'link' => route('agri-support-subcategories.index'),
            ]);
        }

        if ($model instanceof CropEssential && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New CropEssential Pending',
                'description' => 'Crop Essential "' . $model->brand_name . '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'crop_essential',
                'link' => route('crop-essentials.index'),
            ]);
        }

        if ($model instanceof SubEvent && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New SubEvent Pending',
                'description' => 'Sub Event "' . $model->title . '" has been created.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'sub_event',
                'link' => route('sub-events.index'),
            ]);
        }

        if ($model instanceof WarehouseSubCategories && $model->status === 'pending') {
            AdminNotification::create([
                'title' => 'New Warehouse Pending',
                'description' => 'Warehouse SubCategory "' . $model->title . '" has been added.',
                'user_id' => $model->user_id ?? 0,
                'type' => 'warehouse',
                'link' => route('warehouse-sub-categories.index'),
            ]);
        }
    }

    /**
     * Handle updated event
     */
    public function updated($model)
    {
        if ($model instanceof TradehubInnerSubCategories && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'Tradehub Status Pending',
                    'description' => 'Tradehub "' . $model->name .  '"  was updated.',
                    'user_id' => $model->user_id,
                    'type' => 'tradehub',
                    'link' => route('tradehub-innersubcategories.index'),
                ]);
            }
        }

        if ($model instanceof AgriGuidePdf && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'AgriGuide PDF Pending',
                    'description' => 'Agri Guide PDF "' . $model->title . '" was updated.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'agri_guide_pdf',
                    'link' => route('agriguide-pdfs.index'),
                ]);
            }
        }

        if ($model instanceof AgriGuideVideo && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'AgriGuide Video Pending',
                    'description' => 'Agri Guide Video "' . $model->title . '" was updated.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'agri_guide_video',
                    'link' => route('agriguide-videos.index'),
                ]);
            }
        }

        if ($model instanceof AgriNews && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'AgriNews Status Pending',
                    'description' => 'Agri News "' . $model->title . '" status changed to ' . $model->status . '.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'agri_news',
                    'link' => route('agri-news.index'),
                ]);
            }
        }

        if ($model instanceof AgriSupportSubCategory && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'AgriSupport Pending',
                    'description' => 'SubCategory "' . $model->title . '" status changed to ' . $model->status . '.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'agri_support',
                    'link' => route('agri-support-subcategories.index'),
                ]);
            }
        }

        if ($model instanceof CropEssential && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'CropEssential Pending',
                    'description' => 'Crop Essential "' . $model->brand_name . '" was updated.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'crop_essential',
                    'link' => route('crop-essentials.index'),
                ]);
            }
        }

        if ($model instanceof SubEvent && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'SubEvent Pending',
                    'description' => 'Sub Event "' . $model->title . '" was updated.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'sub_event',
                    'link' => route('sub-events.index'),
                ]);
            }
        }

        if ($model instanceof WarehouseSubCategories && $model->isDirty('status')) {
            if ($model->status === 'pending') {
                AdminNotification::create([
                    'title' => 'Warehouse Pending',
                    'description' => 'Warehouse SubCategory "' . $model->title . '" status changed to ' . $model->status . '.',
                    'user_id' => $model->user_id ?? 0,
                    'type' => 'warehouse',
                    'link' => route('warehouse-sub-categories.index'),
                ]);
            }
        }
    }
}
