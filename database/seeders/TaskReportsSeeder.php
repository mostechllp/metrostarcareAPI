<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskReportsSeeder extends Seeder
{
    /**
     * Seed the `task_reports` table (318 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 2, 'employee_id' => 10, 'date' => '2026-06-08', 'tasks_completed' => '# Mostech HRMS

- Tested the admin portal
- Removed static companies list
- Added manual employee id field in add employee
- Changed favicon based on light / dark themes
- Added half day leave request in employee

# Others

- Uploaded metrostarcare files to hostinger and made it live

- Added WhatsApp and Call floating buttons in fathcreative
- Analysed how the fath performance in mobile is low using page speed', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 12:32:34', 'updated_at' => '2026-06-09 05:36:41', 'deleted_at' => null],
            ['id' => 3, 'employee_id' => 6, 'date' => '2026-06-08', 'tasks_completed' => 'SKILL TECH POSTER 1
SKILLTECH POSTER 2
SKILL TECH POSTER 3

LAYOUT EDIT, 3 POSTER EDIT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 12:40:07', 'updated_at' => '2026-06-10 03:13:37', 'deleted_at' => null],
            ['id' => 4, 'employee_id' => 4, 'date' => '2026-06-08', 'tasks_completed' => 'Working on the design and development of the Autoyzone website, focusing on creating a modern, responsive, and user-friendly interface. Implemented core website pages, optimized layout structure, and ensured seamless navigation to enhance user experience and support the company\'s online presence.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 12:43:20', 'updated_at' => '2026-06-08 12:43:20', 'deleted_at' => null],
            ['id' => 5, 'employee_id' => 9, 'date' => '2026-06-08', 'tasks_completed' => '- Share poster + Status & link in Discussion group -City Nuts & City Lassi 
-Add Item delivery partners
-Add images talabat 
-Create sheet credential 
-Post poster -Curve', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 13:06:59', 'updated_at' => '2026-06-08 13:06:59', 'deleted_at' => null],
            ['id' => 6, 'employee_id' => 5, 'date' => '2026-06-08', 'tasks_completed' => '* Home Page Redesign
* About Page Redesign
* Product Listing Page Redesign
* Created Product Details Page
* Designed Cart Page
* Designed Wishlist Page
* Designed Checkout Page
* Designed Login Page', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 13:15:15', 'updated_at' => '2026-06-08 13:15:15', 'deleted_at' => null],
            ['id' => 7, 'employee_id' => 3, 'date' => '2026-06-08', 'tasks_completed' => 'Created content for 3 keywords for FATH Creative.

Submitted FATH Creative pages for reindexing in Google Search Console.

Optimized meta titles and meta descriptions fath creative website website.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 13:47:17', 'updated_at' => '2026-06-08 13:47:17', 'deleted_at' => null],
            ['id' => 8, 'employee_id' => 7, 'date' => '2026-06-08', 'tasks_completed' => '1', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-08 16:55:17', 'updated_at' => '2026-06-08 16:55:17', 'deleted_at' => null],
            ['id' => 9, 'employee_id' => 10, 'date' => '2026-06-09', 'tasks_completed' => '- Changed floating icons tooltip text in fath

# Mos HRMS

- Tested if resume parsing working correctly
- Removed task report editing and deleting in admin and added remarks adding
- Added edit and delete task reports for employees
- Restyled employee task report UI
- Made attendance table in admin organized
- Created screens for projects, tasks assigning for multiple employees in admin
- Added tasks in employee dashboard and details view menu too (under development till the api is done)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 12:35:41', 'updated_at' => '2026-06-09 12:35:41', 'deleted_at' => null],
            ['id' => 10, 'employee_id' => 3, 'date' => '2026-06-09', 'tasks_completed' => '1. Fath Creative SEO audit and coordinated with Anu.

2. Audited TheSay Pharma website and marked the issues.

3. Generated anchor text for missing pages thesaypharma.

4. Worked on keyword mapping using Semrush.

5. Submitted pending Fath Creative pages for indexing.

6. Submitted TheSay Pharma pages for indexing (Pending)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 12:37:41', 'updated_at' => '2026-06-09 12:37:41', 'deleted_at' => null],
            ['id' => 11, 'employee_id' => 6, 'date' => '2026-06-09', 'tasks_completed' => 'THESAY PTSD POSTER
ALBINISM POSTER
MUHARRAM (2) 
CITYNUT FOOTBALL
MOSTECH HIRING

SKILTECH LAYOUT EDIT
MUHARRAM EDIT
MOSTECH HIRING EDIT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 12:37:46', 'updated_at' => '2026-06-10 03:19:50', 'deleted_at' => null],
            ['id' => 12, 'employee_id' => 4, 'date' => '2026-06-09', 'tasks_completed' => 'Created and updated the design of the Autyzone website, enhancing the user interface, layout structure, and overall user experience. Implemented design improvements and refinements based on project requirements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 12:38:33', 'updated_at' => '2026-06-09 12:38:33', 'deleted_at' => null],
            ['id' => 13, 'employee_id' => 5, 'date' => '2026-06-09', 'tasks_completed' => '* Fixed responsive design issues across the website.
* Designed and developed the My Profile page.
* Designed the Orders page.
* Designed the View Order Details page.
* Created the Add Address page.
* Added new cards and enhanced the UI design of the Home Page.
* Improved the layout and design of the About Page', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 13:05:17', 'updated_at' => '2026-06-09 13:05:17', 'deleted_at' => null],
            ['id' => 14, 'employee_id' => 9, 'date' => '2026-06-09', 'tasks_completed' => '-Share poster + link in Status & Discussion group-City nuts 
-Mostech Insta & Linkdin posting 
-Content create 
-Schedule posters
-Update tracking sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 13:13:22', 'updated_at' => '2026-06-09 13:13:22', 'deleted_at' => null],
            ['id' => 15, 'employee_id' => 2, 'date' => '2026-06-09', 'tasks_completed' => '1. Added contents to FathCreative.
2. Fixed h1 tag issue in fath
3.Fixed email spammers issue in fath
4.Solved 404 issue in fath
5.Solved 301 redirection in Pharma
6.Solved attendance punch in and punchout timezone issue in HRMs
7.Fixed task report edit and delete issue in HRMS
8.Fixed leave allocation in HRMS', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 13:34:49', 'updated_at' => '2026-06-09 13:34:49', 'deleted_at' => null],
            ['id' => 16, 'employee_id' => 8, 'date' => '2026-06-10', 'tasks_completed' => '1	NOOR AL SABEEL	TAB CASE 1 (EDIT)
2	NOOR AL SABEEL	IPHONE (EDIT)
3	NOOR AL SABEEL	TAB CASE 2 (EDIT)
4	NOOR AL SABEEL	MOBILE CASE (EDIT)
5	STARCARE	WELCOME POSTER (EDIT)
6	HAMDA	MUHARRAM
7	NOOR	MUHARRAM
8	NOSTALGIA	MUHARRAM
9	CITY NUTS	PISTACHIO
10	NOSTALGIA	PARTY TIME SANUF (EDT)
11	MOSTECH	MUHARRAM', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:05:02', 'updated_at' => '2026-06-10 18:05:02', 'deleted_at' => null],
            ['id' => 17, 'employee_id' => 10, 'date' => '2026-06-10', 'tasks_completed' => '- Tried to clone skillfe
 
# Mos HRMS
- Restyled employee dashboard
- Added working hours in attendance table
- Fixed attendance edit errors
- Implemented location fetching while punching in and out.
- Fixed location not saving properly and displaying issues
- Added recent changes to the site
- Made text areas in task report modal resizable and scrollable
- Fixed pending punch out error

- Fixed Probim error in add / edit employee', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:11:35', 'updated_at' => '2026-06-10 18:32:13', 'deleted_at' => null],
            ['id' => 18, 'employee_id' => 4, 'date' => '2026-06-10', 'tasks_completed' => 'Completed the required updates and enhancements for the Autyzone website, including content revisions, design improvements, and functionality updates. Verified all changes and ensured the website is updated and functioning as expected.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:16:21', 'updated_at' => '2026-06-10 18:16:21', 'deleted_at' => null],
            ['id' => 19, 'employee_id' => 6, 'date' => '2026-06-10', 'tasks_completed' => 'CITYLASSI MENU COMPLETED
SKILLTEH A+ poster
skilltech A+ image (5) no poster
skilltech A+ image (5) resize website
Muharram Dr noushd 
muharram Dr Noushad redesign
⁠Starcare edits', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:19:33', 'updated_at' => '2026-06-10 18:19:33', 'deleted_at' => null],
            ['id' => 20, 'employee_id' => 7, 'date' => '2026-06-09', 'tasks_completed' => 'No specified task where there to complete.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:26:30', 'updated_at' => '2026-06-10 18:30:28', 'deleted_at' => null],
            ['id' => 21, 'employee_id' => 9, 'date' => '2026-06-10', 'tasks_completed' => '-Starcare -Ad activity report 
-Share poster + link in Status & Discussion group-City nuts
-Mostech ,Mosbiz ,Hamda,Noor insta post 
-Share Approved poster in approved group & update tracking sheet 

-', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:34:58', 'updated_at' => '2026-06-10 18:34:58', 'deleted_at' => null],
            ['id' => 22, 'employee_id' => 20, 'date' => '2026-06-10', 'tasks_completed' => '1. Updated the candidate tracker
2. Contacted remaining candidates to verify their availability to do the task
3. Formally emailed the assessment guidelines to the remaining candidates
4.Login to the company hrms', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:35:38', 'updated_at' => '2026-06-10 18:35:38', 'deleted_at' => null],
            ['id' => 23, 'employee_id' => 3, 'date' => '2026-06-10', 'tasks_completed' => '1. Created  Home and about page content with target keywords.
2. Converted 2 content in Portuguese language.
3. Updated duplicate content and made the Home and About pages 
4. Submitted the Thesay Pharma website pages for indexing 
5. Fath Audit', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 18:49:03', 'updated_at' => '2026-06-10 18:49:03', 'deleted_at' => null],
            ['id' => 24, 'employee_id' => 5, 'date' => '2026-06-10', 'tasks_completed' => 'Hero banner video redesign.
Added product images.
Updated product names.
Product hover effect redesign.
Added social media links in the footer.
Privacy Policy page design.
Terms and Conditions page design.
Checked responsiveness.
Fixed responsive issues', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 19:01:29', 'updated_at' => '2026-06-10 19:01:29', 'deleted_at' => null],
            ['id' => 25, 'employee_id' => 2, 'date' => '2026-06-10', 'tasks_completed' => '1.Fixed apis in HRMs
2.SEO Fath
3.SEO Thesay', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 21:44:44', 'updated_at' => '2026-06-10 21:44:44', 'deleted_at' => null],
            ['id' => 26, 'employee_id' => 7, 'date' => '2026-06-10', 'tasks_completed' => 'Poster', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-10 22:47:43', 'updated_at' => '2026-06-10 22:47:43', 'deleted_at' => null],
            ['id' => 27, 'employee_id' => 10, 'date' => '2026-06-11', 'tasks_completed' => '# MOS HRMS
- Fixed offboarding not displaying
- Added apis for saving offboarding progress
- Rearranges offboarding steps
- Fixed improper error messages in offboarding initiation
- Tested and recorded offboarding APIs to implement and fix
- Restyled letters clearance in offboarding

- Research about HRMS extension plan', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:04:07', 'updated_at' => '2026-06-11 18:04:07', 'deleted_at' => null],
            ['id' => 28, 'employee_id' => 6, 'date' => '2026-06-11', 'tasks_completed' => 'Starcare Muharram
Dr Noushad Muharram
Dr Noushad Muharram
Saygen Muharram
Thesay Muharram
MOSTECH PERFORMANCE MARKATER HIRING 
STARCARE ALI AKBAR', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:07:12', 'updated_at' => '2026-06-11 18:07:12', 'deleted_at' => null],
            ['id' => 29, 'employee_id' => 3, 'date' => '2026-06-11', 'tasks_completed' => '1. Listed pending SEO tasks for projects.
2. Coordinated with Anu and Albin regarding SayGen Genetics and Fath website updates.
3. Created the Fath SEO report (pending ).
4. Competitor analysis for fath creative.
5. Re-audited fath and saygen website. 
6. indexing requests for SayGen Genetics website pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:16:19', 'updated_at' => '2026-06-11 18:17:41', 'deleted_at' => null],
            ['id' => 30, 'employee_id' => 4, 'date' => '2026-06-11', 'tasks_completed' => '1 .Completed the requested updates and enhancements on the Autyzone website, including content and functionality improvements.

2. Performed SEO updates on the Saygen website, addressing optimization issues .', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:30:36', 'updated_at' => '2026-06-11 18:30:36', 'deleted_at' => null],
            ['id' => 31, 'employee_id' => 20, 'date' => '2026-06-11', 'tasks_completed' => '1.Updated the candidate tracker.
2.Contacted remaining candidates
3.check the completed task and share the details to the team
4.Conducted gmeet discussion with the shortlisted candidates with Mr Shanoob and Mr Nihad.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:36:21', 'updated_at' => '2026-06-11 18:36:21', 'deleted_at' => null],
            ['id' => 32, 'employee_id' => 9, 'date' => '2026-06-11', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts & City lassi 
-post in insta & linkdin -Mostech & Mosbiz 
-Create content 
-Give muharram references 
-Upload images (senthil)in to drive
-Schedule poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:38:27', 'updated_at' => '2026-06-11 18:38:27', 'deleted_at' => null],
            ['id' => 33, 'employee_id' => 5, 'date' => '2026-06-11', 'tasks_completed' => '• Designed the Home Page for the City Lassi website.
• Created the home page layout and visual design.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 18:47:20', 'updated_at' => '2026-06-11 18:47:20', 'deleted_at' => null],
            ['id' => 34, 'employee_id' => 2, 'date' => '2026-06-11', 'tasks_completed' => '1.Updated fath all pages SEO issues.
* solved broked link issue
* solved low content issue
* solved 404 issue
* done 301 redirection
* generated sitemap for all pages
* fixed .htaccess code
2.Updated thesay pharma 4xx issue and fixed.
3.Updated 301 redirection for all content pages in thesay.
4.Solved project adding issue in probim need to push the code tommorrow
5.Assigned jeevan citylassi by reviewing the existing website.
6.Tested Citynuts and Autyzone.
7.Assigned Albin Saygen seo and uploaded files into server.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 19:22:56', 'updated_at' => '2026-06-11 19:22:56', 'deleted_at' => null],
            ['id' => 35, 'employee_id' => 7, 'date' => '2026-06-11', 'tasks_completed' => 'Video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-11 21:34:56', 'updated_at' => '2026-06-11 21:34:56', 'deleted_at' => null],
            ['id' => 36, 'employee_id' => 8, 'date' => '2026-06-11', 'tasks_completed' => '1	MOSBIZ	MUHARRAM
2	NOOR	HEAVY DUTY BLACK FORK
3	NOOR	HEAVY DUTY BLACK SPOON
4	NOSTALGIA	MUHARRAM (EDIT)
5	STARCARE	WELCOME POSTER Dr. Akshay - MOTION POSTR
6	CITY NUTS	MUHARRAM
7	STARCARE	WELCOME POSTER Dr. Akshay (TV Size 9:16)
8	CITY LESSI	MUHARRAM', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 09:01:43', 'updated_at' => '2026-06-12 09:01:43', 'deleted_at' => null],
            ['id' => 37, 'employee_id' => 10, 'date' => '2026-06-12', 'tasks_completed' => '# MOS HRMS
- Fixed attendance graph not displaying in employee dashboard
- Fixed theme not followed by some pages
- Fixed style issues in employee dashboard and other pages
- Added time zone in the punch in / out request
- Created a unified sidebar for both admin & employee
- Started to implement showing menus according to roles permissions

# Metrostarcare
- Removed Dr. Nidhin from doctors list
- Added Dr. Akshay Paduvilavi Anil and DR. YASHWANTH NAG M N in doctors list in both English and Arabic
- Fixed not found errors when switching between English and Arabic languages

# Probim
- Fixed edit employee fetching wrong employee error
- Fixed add project issue
- Added time zone in location fetching', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 18:32:33', 'updated_at' => '2026-06-12 18:32:33', 'deleted_at' => null],
            ['id' => 38, 'employee_id' => 3, 'date' => '2026-06-12', 'tasks_completed' => '1. Fath website on-page optimization.
2. Fixed errors on Fath website pages.
3. Mapped target keywords Semrush.
4. Created 10 new pages for Fath website', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 18:34:16', 'updated_at' => '2026-06-12 18:34:16', 'deleted_at' => null],
            ['id' => 39, 'employee_id' => 4, 'date' => '2026-06-12', 'tasks_completed' => 'Performed SEO updates and created content pages for The Say Pharma.
Carried out SEO optimizations and improvements for Saygen.
Completed SEO updates and enhancements for Fath Creative.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 18:34:23', 'updated_at' => '2026-06-12 18:34:23', 'deleted_at' => null],
            ['id' => 41, 'employee_id' => 5, 'date' => '2026-06-12', 'tasks_completed' => '* Designed and developed the About Page for the City Lassi website.
* Created the Menu Page 
* Developed the Blog Page to showcase articles and updates.
* Built the View Blog Details Page for displaying individual blog content.
* Designed and implemented the Contact Page with user-friendly layout and contact information sectio', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 18:52:38', 'updated_at' => '2026-06-12 18:52:38', 'deleted_at' => null],
            ['id' => 42, 'employee_id' => 20, 'date' => '2026-06-12', 'tasks_completed' => '-contacted new candidates
-update candidate tracker
-setup gmeet discussion with shortlisted candidates with shanoob and nihad', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 18:58:55', 'updated_at' => '2026-06-12 18:58:55', 'deleted_at' => null],
            ['id' => 43, 'employee_id' => 9, 'date' => '2026-06-12', 'tasks_completed' => '-Share poster + link in Status & Discussion grou—City nuts 
-Posting -Mostech ,Fath, city nut 
-Share approved posters in the Approved group & Update sheet 
-manage the new desighners 
-give contents & references  
-Canva edit 
-City nut packet Ai image generate', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 19:00:08', 'updated_at' => '2026-06-12 19:00:08', 'deleted_at' => null],
            ['id' => 44, 'employee_id' => 7, 'date' => '2026-06-12', 'tasks_completed' => 'Video editing 2', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-12 22:26:11', 'updated_at' => '2026-06-12 22:26:11', 'deleted_at' => null],
            ['id' => 46, 'employee_id' => 8, 'date' => '2026-06-12', 'tasks_completed' => '1	NOOR	HEAVY DUTY BLACK SPOON (EDIT)
2	NOOR	HEAVY DUTY BLACK FORK (EDIT)
3	NOSTALGIA	PARTY TIME SANUF (EDT)
4	STARCARE	WELCOME POSTER DR. YASHWANTH
5	CITY NUTS	PISTACHIO (EDIT)
6	NOSTALGIA	UPPUM MULAKUM
7	CITY NUTS	WEEKEND POSTER - A CELEBRATION OF
8	NOOR	WORLD CUP 2026
9	HAMDA	Hygiene
10	NOOR	Hygiene
11	CITY NUTS	MUHARRAM (EDIT)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 09:03:26', 'updated_at' => '2026-06-13 09:03:26', 'deleted_at' => null],
            ['id' => 47, 'employee_id' => 6, 'date' => '2026-06-12', 'tasks_completed' => 'City Nuts Muharram
Citynuts weekend poster
Starcare Skin Tag Removal
starcare Fifa slide
citylssi fifa slide image', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 09:38:46', 'updated_at' => '2026-06-13 09:38:46', 'deleted_at' => null],
            ['id' => 48, 'employee_id' => 2, 'date' => '2026-06-12', 'tasks_completed' => '1. Fixed login punch out timezone issue in probim
2. Fixed employee updating email issue.
3. Fixed issue while adding projects in probim.
4. Tested citylassi
5. Assigned Starcare to fidha
6. Assigned thesay file content uploading to Albin 
7. Uploaded files to thesay.
8. Uploaded files to Saygen', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 09:40:14', 'updated_at' => '2026-06-13 09:40:14', 'deleted_at' => null],
            ['id' => 49, 'employee_id' => 8, 'date' => '2026-06-13', 'tasks_completed' => '1	NOOR	Hygiene (EDIT)
2	HAMDA	Hygiene (EDIT)
3	HAMDA	WORLD CUP 2026
4	NOSTALGIA	WORLD CUP 2026
5	CITY NUTS	DRY BLUEBERRY', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:03:47', 'updated_at' => '2026-06-13 13:03:47', 'deleted_at' => null],
            ['id' => 50, 'employee_id' => 6, 'date' => '2026-06-13', 'tasks_completed' => 'CITY NUTS SLIDE POSTER (4)
CITYLASSI SHAKE POSTER', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:03:52', 'updated_at' => '2026-06-13 14:07:09', 'deleted_at' => null],
            ['id' => 51, 'employee_id' => 4, 'date' => '2026-06-13', 'tasks_completed' => 'Added and updated SEO content for the Fath Creative website.
Completed HRMS module management integration for the Mostech platform.
Updated the employee-side request module in the Mostech HRMS system.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:09:55', 'updated_at' => '2026-06-13 13:09:55', 'deleted_at' => null],
            ['id' => 52, 'employee_id' => 2, 'date' => '2026-06-13', 'tasks_completed' => 'Solved login issue in hrms
Assigned Jeevan city lassi updates
Solved permission issue prblem in api.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:10:09', 'updated_at' => '2026-06-13 13:10:09', 'deleted_at' => null],
            ['id' => 53, 'employee_id' => 3, 'date' => '2026-06-13', 'tasks_completed' => '1. Rechecked Fath Creative content and coordinated the issues with Albin.
2. Attended a weekend meeting
3. Submitted page indexing requests through GSC.
4. Added keywords in SEMrush.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:13:37', 'updated_at' => '2026-06-13 13:13:37', 'deleted_at' => null],
            ['id' => 54, 'employee_id' => 10, 'date' => '2026-06-13', 'tasks_completed' => '# MOS HRMS
- tested unified sidebar, need to add some permissions in API response
- merged all recent changes to dev branch for testing

# Probim
- removed unnecessary mandatory fields in task submission while punching out

# Metrostarcare
- Remove .html from URL
- Fixed some doctors profile not accessible
- Fixed some doctors image not loading properly
- Added favicon to every pages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:18:10', 'updated_at' => '2026-06-13 13:18:10', 'deleted_at' => null],
            ['id' => 55, 'employee_id' => 5, 'date' => '2026-06-13', 'tasks_completed' => '* Resolved responsive design issues on the Blog page.
* Fixed responsiveness issues on the View Blog Details page.
* Added social media links to the website footer.
* Updated and improved the Popular Drinks section design.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:24:25', 'updated_at' => '2026-06-13 13:24:25', 'deleted_at' => null],
            ['id' => 56, 'employee_id' => 20, 'date' => '2026-06-13', 'tasks_completed' => '1.Weekly All-hands Meeting-Joined the weekly meeting with all employees. Discussed ongoing projects, team updates, and upcoming priorities.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 13:43:18', 'updated_at' => '2026-06-13 13:43:18', 'deleted_at' => null],
            ['id' => 57, 'employee_id' => 9, 'date' => '2026-06-13', 'tasks_completed' => '-Manage desighner 
-Meeting 
-Share approved posters in the Approved group & Update Sheet 
-Posting Insta-Fath ,City nuts , Mostech ,Noor 
-Linkdin-Mostech 
-Share poster + link in Status & Discussion group-City lassi &City nuts', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-13 14:09:20', 'updated_at' => '2026-06-13 14:09:20', 'deleted_at' => null],
            ['id' => 58, 'employee_id' => 8, 'date' => '2026-06-15', 'tasks_completed' => '1	STARCARE	WELCOME POSTER DR. YASHWANTH - MP
2	NOOR	Hygiene (EDIT)
3	HAMDA	Hygiene (EDIT)
4	SKILLTECH	COMPANY PROFILE (7 PAGES)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:01:54', 'updated_at' => '2026-06-15 18:01:54', 'deleted_at' => null],
            ['id' => 59, 'employee_id' => 10, 'date' => '2026-06-15', 'tasks_completed' => '# Skilltech
- Created clone of homepage and added animations to sections using framer motion
- Added products dropdown main menus
- Redesigned hero banner, added a full size video as hero banner background
- Removed heading redundancy 
- Aligned the sections to maintain the style
- Added a video showcase section which shows videos from their youtube channel
- Hosted the site on vercel - https://skilltech-sooty.vercel.app/', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:08:03', 'updated_at' => '2026-06-15 18:08:03', 'deleted_at' => null],
            ['id' => 60, 'employee_id' => 5, 'date' => '2026-06-15', 'tasks_completed' => '1. Researched the CityNuts backend workflow.
2. Redesigned the CityLassi pages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:14:13', 'updated_at' => '2026-06-15 18:14:13', 'deleted_at' => null],
            ['id' => 61, 'employee_id' => 3, 'date' => '2026-06-15', 'tasks_completed' => '1. Fath Creative SEO report created.
2. Metro Starcare website re-audit completed.
3. On-page issues shared with the web team.
4. Keywords added in SEMrush.
5. On-page corrections completed for 2 new doctor pages and Review schema generated.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:17:26', 'updated_at' => '2026-06-15 18:17:26', 'deleted_at' => null],
            ['id' => 62, 'employee_id' => 6, 'date' => '2026-06-15', 'tasks_completed' => 'Mostech welcome post
Skilltech story size (K SHAPE IR TOUCH PODIUM)
Skilltech Insta post size
Starcare nose piercing
Skilltech K SHAPE IR TOUCH PODIUM 2
Skilltech K SHAPE IR TOUCH PODIUM 3
 
SKILLTECH EDIT ALL POST', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:18:39', 'updated_at' => '2026-06-15 18:18:39', 'deleted_at' => null],
            ['id' => 63, 'employee_id' => 4, 'date' => '2026-06-15', 'tasks_completed' => '1.Autyzone – Implement new updates and enhancements.
2.Probim HRMS – Resolve reported issues and implement new features.
3.Mostech HRMS – Resolve reported issues and implement new features.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:20:24', 'updated_at' => '2026-06-15 18:20:24', 'deleted_at' => null],
            ['id' => 64, 'employee_id' => 7, 'date' => '2026-06-13', 'tasks_completed' => 'Videos editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:32:15', 'updated_at' => '2026-06-15 18:32:15', 'deleted_at' => null],
            ['id' => 65, 'employee_id' => 20, 'date' => '2026-06-15', 'tasks_completed' => '--updated candidate tracker.
--reached out new video editing candidates to get their  details and checked their availability to do the trail round', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 18:32:35', 'updated_at' => '2026-06-15 18:32:35', 'deleted_at' => null],
            ['id' => 66, 'employee_id' => 9, 'date' => '2026-06-15', 'tasks_completed' => '-Share poster + link in Status & Discussion grou—City lassi & City Nuts 
-Manage desighners 
-Posting -Fath & mostech 
-Create Folder & Upload all layouts in drive 
-Canva edits 
-Approve posters & Share', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 19:00:01', 'updated_at' => '2026-06-15 19:00:01', 'deleted_at' => null],
            ['id' => 67, 'employee_id' => 2, 'date' => '2026-06-15', 'tasks_completed' => '*Daily Update – Monday, June 15, 2026*

1. Completed the refresh token API implementation.
2. Completed the break-related APIs.
3. Resolved Salman\'s punch-in issue.
4. Tested CityNuts and assigned it to Jeeva for further work.
5. Tested AutyZone, reported the updates to Albin, and shared the relevant link in the group.
6. Fixed the punch-out issue in Probim.
7. Briefed Fidha on the SkillTech task.
8. Resolved Aswathi\'s email issue by resetting her password.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 19:11:34', 'updated_at' => '2026-06-15 19:11:34', 'deleted_at' => null],
            ['id' => 68, 'employee_id' => 7, 'date' => '2026-06-15', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-15 22:24:04', 'updated_at' => '2026-06-15 22:24:04', 'deleted_at' => null],
            ['id' => 69, 'employee_id' => 6, 'date' => '2026-06-16', 'tasks_completed' => 'SKILLTECH EDIT 1
SKILLTECH EDIT 2
SKILLTECH EDIT 3
SKILLTECH EDIT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 18:01:34', 'updated_at' => '2026-06-17 08:54:12', 'deleted_at' => null],
            ['id' => 70, 'employee_id' => 4, 'date' => '2026-06-16', 'tasks_completed' => '1. Autyzone website updates
2. mostech HRMS live issues solved', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 18:02:27', 'updated_at' => '2026-06-16 18:02:27', 'deleted_at' => null],
            ['id' => 71, 'employee_id' => 8, 'date' => '2026-06-16', 'tasks_completed' => '1	STARCARE	WELCOME POSTER DR. YASHWANTH - MP
2	NOOR	Hygiene (EDIT)
3	HAMDA	Hygiene (EDIT)
4	SKILLTECH	COMPANY PROFILE (7 PAGES)
1	STARCARE	Dr. Akshay A5 (2)
2	STARCARE	DR. YASHWANTH A5 (2)
3	CITY LESSI	TV 16:9 PASSION FRUIT MOJITO
4	CITY LESSI	TV 16:9 CITY LESSI
5	CITY LESSI	TV 16:9 BLUE OCEAN MOJITO
6	CITY LESSI	IMAGE GENERATION (1)
7	HAMDA	IMAGE GENERATION (1)
8	HAMDA	5 section black base container', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 18:07:19', 'updated_at' => '2026-06-16 18:07:19', 'deleted_at' => null],
            ['id' => 72, 'employee_id' => 10, 'date' => '2026-06-16', 'tasks_completed' => '# MOS HRMS
- Fixed sidebar modules
- Added two submenus for task reports

# Skilltech
- Redesigned hero banner
- Restyled partners
- Fixed alignment issues
- Designed Footer', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 18:39:22', 'updated_at' => '2026-06-16 18:39:22', 'deleted_at' => null],
            ['id' => 73, 'employee_id' => 9, 'date' => '2026-06-16', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts& City Lassi
-Managing Desighners 
-Share approved posters
-Create &Update sheet
-Video posting -Hamda & City lassi 
-Schedule poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 18:50:51', 'updated_at' => '2026-06-16 18:50:51', 'deleted_at' => null],
            ['id' => 74, 'employee_id' => 5, 'date' => '2026-06-16', 'tasks_completed' => 'Website Page Design & Development:

Service Pages:
* Installation & Configuration
* Indoor LED Screen
* Outdoor LED Screen
* Rental LED Screen
* AV Solutions

Indoor Products Pages:
* Indoor LED Screen
* OLED Series
* Indoor COB (Chip-On-Board)
* Indoor Customised LED Screen

Outdoor Products Pages:
* Outdoor LED Screen
* Outdoor Mesh Screen
* Outdoor Flexible LED
* Outdoor Customised LED Screen

Innovative LED Screens Pages:
* Smart Classroom LED System
* Interactive Conference LED
* Kinetic LED Screen
* Spherical LED Screen
* Transparent Glass LED Screen
* Transparent Film LED Screen

LCD & Kiosk Pages:
* Kiosk & Poster Screen
* Video Wall', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 19:05:32', 'updated_at' => '2026-06-16 19:05:32', 'deleted_at' => null],
            ['id' => 75, 'employee_id' => 2, 'date' => '2026-06-16', 'tasks_completed' => '1. Updated the Pharma website sitemap.
2. Resolved the login issue in Probim.
3. Fixed the project time entry issue in Probim.
4. Resolved the sidebar API issue in Mostech.
5. Assigned Probiz-related tasks to Albin.
6. Tested the Autyzone website and shared the required updates with Albin.
7. Conducted project review meetings with Fidha, Nihad, Shanoob, Albin, and Jeevan individually, as well as a group meeting, to discuss project status, progress, and reported issues.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 20:22:20', 'updated_at' => '2026-06-16 20:22:20', 'deleted_at' => null],
            ['id' => 76, 'employee_id' => 20, 'date' => '2026-06-16', 'tasks_completed' => '--updated candidate tracker
--configured new sim
--reached out to candidates to get their updates', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 21:07:24', 'updated_at' => '2026-06-16 21:07:24', 'deleted_at' => null],
            ['id' => 77, 'employee_id' => 7, 'date' => '2026-06-16', 'tasks_completed' => '2 videos editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-16 23:49:12', 'updated_at' => '2026-06-16 23:49:12', 'deleted_at' => null],
            ['id' => 78, 'employee_id' => 3, 'date' => '2026-06-16', 'tasks_completed' => '1. Collected information and references for healthcare-related pages.
2. Content created for 6 target keywords.
3. One service page content created 
4. Analyzed GSC and GA4 data', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 09:39:47', 'updated_at' => '2026-06-17 09:41:23', 'deleted_at' => null],
            ['id' => 79, 'employee_id' => 3, 'date' => '2026-06-17', 'tasks_completed' => '1. Created 3 keyword-targeted pages for Metro starcare.
2. Create homepage content for Metro starcare with targeted keywords.
3. Requested reindexing for pending Pharma website pages.
4. Tracked  fath Creative keyword rankings.
5. Attended Fath Creative client meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 18:09:37', 'updated_at' => '2026-06-17 18:13:23', 'deleted_at' => null],
            ['id' => 80, 'employee_id' => 8, 'date' => '2026-06-17', 'tasks_completed' => '1	HAMDA	IMAGE GENERATION 1 (EDIT)
2	PIXON	COMPANY PROFILE (8 PAGES)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 18:10:49', 'updated_at' => '2026-06-17 18:10:49', 'deleted_at' => null],
            ['id' => 81, 'employee_id' => 4, 'date' => '2026-06-17', 'tasks_completed' => '1.Completed Autyzone website updates and redesigned the About Us page and Home Page sections.
2.Worked on Mostech HRMS issues and implemented role-based sidebar visibility according to user roles and permissions.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 18:30:40', 'updated_at' => '2026-06-17 18:30:40', 'deleted_at' => null],
            ['id' => 82, 'employee_id' => 9, 'date' => '2026-06-17', 'tasks_completed' => '-Share poster + link in Status & Discussion group—City Nuts 
-Post-Fath 
-Manage desighners 
-Share approved posters 
-Update Sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 18:51:25', 'updated_at' => '2026-06-17 18:51:25', 'deleted_at' => null],
            ['id' => 83, 'employee_id' => 20, 'date' => '2026-06-17', 'tasks_completed' => '--updated candidate tracker
--contacted gtech, cda, iidm institutes to inform video editor vacancies
--contacted video editor candidates to get their details', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 19:08:05', 'updated_at' => '2026-06-17 19:08:05', 'deleted_at' => null],
            ['id' => 84, 'employee_id' => 2, 'date' => '2026-06-17', 'tasks_completed' => '1. Resolved the refresh token issue in the HRMS application.
2. Implemented role-based access for HR Managers in the HRMS portal.
3. Tested the Pixon website and shared the required updates with Jeevan.
4. Tested the Autyzone website and provided update requirements to Albin.
5.Attended a project discussion meeting with Fath.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 20:30:56', 'updated_at' => '2026-06-17 20:30:56', 'deleted_at' => null],
            ['id' => 85, 'employee_id' => 5, 'date' => '2026-06-17', 'tasks_completed' => 'Fixed spacing issues in the Pixon project.
Resolved responsive design issues.
Added new images to the website.
Created and implemented several new design elements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-17 22:01:29', 'updated_at' => '2026-06-17 22:01:29', 'deleted_at' => null],
            ['id' => 86, 'employee_id' => 6, 'date' => '2026-06-17', 'tasks_completed' => 'SKILLTECH EDIT
MASOOK PROFILE', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 09:23:30', 'updated_at' => '2026-06-18 09:23:30', 'deleted_at' => null],
            ['id' => 87, 'employee_id' => 4, 'date' => '2026-06-18', 'tasks_completed' => 'Creating the Tesali Supermarket website with Home, About Us, Products, and Contact Us pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:07:29', 'updated_at' => '2026-06-18 18:07:29', 'deleted_at' => null],
            ['id' => 88, 'employee_id' => 8, 'date' => '2026-06-18', 'tasks_completed' => '1	HAMDA	IMAGE GENERATION 1 (EDIT)
2	PIXON	COMPANY PROFILE (5 PAGES)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:13:26', 'updated_at' => '2026-06-18 18:13:26', 'deleted_at' => null],
            ['id' => 89, 'employee_id' => 10, 'date' => '2026-06-18', 'tasks_completed' => '# Probim
- Fixed pending punch out time not showing issue
- Implemented refresh token
- Tested implemented features
- Removed salary structure from payroll

# Metrostarcare
- Added Dr. Lenoy Leelakrishnan to slide in index, doctors list and created individual profile in both the languages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:16:38', 'updated_at' => '2026-06-18 18:16:38', 'deleted_at' => null],
            ['id' => 90, 'employee_id' => 6, 'date' => '2026-06-18', 'tasks_completed' => 'Skill tech edits 
Profile page 4', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:22:13', 'updated_at' => '2026-06-18 18:22:13', 'deleted_at' => null],
            ['id' => 91, 'employee_id' => 5, 'date' => '2026-06-18', 'tasks_completed' => 'Continued redesign of the Pixon website.
Updated website layout and UI elements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:30:53', 'updated_at' => '2026-06-18 18:30:53', 'deleted_at' => null],
            ['id' => 92, 'employee_id' => 9, 'date' => '2026-06-18', 'tasks_completed' => '-Share poster + link in Status & Discussion group-City lassi & City nuts 
-Manage desighner 
-Post Hamda 
-Schedule posters
-Share Approved posters 
Update tracking sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:41:40', 'updated_at' => '2026-06-18 18:41:40', 'deleted_at' => null],
            ['id' => 93, 'employee_id' => 20, 'date' => '2026-06-18', 'tasks_completed' => '--Hunt motion graphics candidates in linkedln
--shared the details in team group
--contacted the shortlisted candidates to get their details
--contacted Arena, Bayspro to let them know about the vacancy in motion graphics
--scheduled gmeet interview for the shortlisted candidates and attended with Mr shanoob and Mr nihad', 'plan_tomorrow' => 'Contact shynu,abhinav
ashif only available on saturday
follow up rithik
follow up sanjay', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 18:52:06', 'updated_at' => '2026-06-18 18:52:06', 'deleted_at' => null],
            ['id' => 94, 'employee_id' => 2, 'date' => '2026-06-18', 'tasks_completed' => '1. Replaced the banner on the Pharma website index page.
2. Added the header and footer sections to the Pharma website\'s 404 page.
3. Resolved the refresh token issue in Probim.
4. Fixed the time-related issue in Probim.
5. Resolved the login issue in Probim.
6. Tested the Pixon website and shared the required updates with Jeevan.
7. Tested the Tasali website and provided the necessary updates to Albin.
8. Shared Metrostarcare website content with Fidha and requested clarification on the required website details.
9. Completed the Payroll API development in Probim.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-18 19:47:57', 'updated_at' => '2026-06-18 19:47:57', 'deleted_at' => null],
            ['id' => 95, 'employee_id' => 8, 'date' => '2026-06-19', 'tasks_completed' => '1	NOOR	FATHERS DAY
2	NOOR	5 section black base container
3	NOOR	Hygiene (EDIT)
4	NOOR	HEAVY DUTY BLACK FORK (EDIT)
5	HAMDA	1 section black base container
6	NOOR	1 section black base container
7	CITY NUTS	Dry Pineapple
8	CITY NUTS	WALNUT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:01:01', 'updated_at' => '2026-06-19 18:01:01', 'deleted_at' => null],
            ['id' => 96, 'employee_id' => 6, 'date' => '2026-06-19', 'tasks_completed' => 'Starcare fathersday
Hamda fathers day
Citynuts Nuts+ Fifa
Citynuts Pickup machine
Thesay Virility day
Thesay veterinary camel day', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:05:44', 'updated_at' => '2026-06-19 18:05:44', 'deleted_at' => null],
            ['id' => 97, 'employee_id' => 10, 'date' => '2026-06-19', 'tasks_completed' => '# Probim
- Implemented APIs for payroll
- Tested implemented features - submit has a backend error
- Started to solve projects addition displaying different employee name than selected, edit is working properly

# MOS HRMS
- Added parent menus leaves and tasks and show their and others tasks and leaves for type HR
- Tested it', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:08:34', 'updated_at' => '2026-06-19 18:08:34', 'deleted_at' => null],
            ['id' => 98, 'employee_id' => 3, 'date' => '2026-06-19', 'tasks_completed' => '1. Created 3 keyword-based pages for Metro Starcare.
2. Created 2 service pages for Metro Starcare.
3. Created 2 FAQ pages for Metro Starcare.
4. Noted the pending SEO tasks
5. Attended a meeting with MOS Family', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:13:26', 'updated_at' => '2026-06-19 18:13:26', 'deleted_at' => null],
            ['id' => 99, 'employee_id' => 9, 'date' => '2026-06-19', 'tasks_completed' => '-Managing Desighners 
-Update Tracking sheet
-Mostech Posting -Insta & Linkdin 
-Fath posting 
-Schedule poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:42:19', 'updated_at' => '2026-06-19 18:42:19', 'deleted_at' => null],
            ['id' => 100, 'employee_id' => 4, 'date' => '2026-06-19', 'tasks_completed' => 'Updated the Tasali website according to the latest client requirements and implemented the requested design changes. Enhanced the overall look and feel of the website by modifying layouts, banners, and visual elements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 18:46:57', 'updated_at' => '2026-06-19 18:46:57', 'deleted_at' => null],
            ['id' => 101, 'employee_id' => 5, 'date' => '2026-06-19', 'tasks_completed' => 'Designed and developed the Admin Login Page.
Designed the Admin Dashboard Page UI.
Created the Category Management Page.
Designed and implemented the Product Management Page.
Developed the Order Management Page.
Created the Customer Management Page.
Implemented Backend Admin Login Authentication and integration.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 19:03:24', 'updated_at' => '2026-06-19 19:03:24', 'deleted_at' => null],
            ['id' => 102, 'employee_id' => 7, 'date' => '2026-06-18', 'tasks_completed' => '1.Video Editing
2.Corrections', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 19:04:08', 'updated_at' => '2026-06-19 19:04:08', 'deleted_at' => null],
            ['id' => 103, 'employee_id' => 20, 'date' => '2026-06-19', 'tasks_completed' => '--update the candidate tracker
--attended team meeting
--contacted some of the candidates to get their updates
--scheduled interview for shynu with shanoob
--updated employee photos to the hrms', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 19:41:14', 'updated_at' => '2026-06-19 19:41:14', 'deleted_at' => null],
            ['id' => 104, 'employee_id' => 2, 'date' => '2026-06-19', 'tasks_completed' => '1. Tested the Tasali website and shared the required updates with Albin.
2. Resolved issues in the Payroll APIs of Probim.
3. Fixed the login issue in Probim.
4. Resolved the punch-out functionality issue in the Mostech Time Tracker.
5. Fixed vendor folder dependency issues and updated Composer packages to restore project functionality.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 20:19:08', 'updated_at' => '2026-06-19 20:19:08', 'deleted_at' => null],
            ['id' => 105, 'employee_id' => 7, 'date' => '2026-06-19', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-19 23:49:10', 'updated_at' => '2026-06-19 23:49:10', 'deleted_at' => null],
            ['id' => 106, 'employee_id' => 3, 'date' => '2026-06-20', 'tasks_completed' => '1. Metro Starcare competitor analysis
2. Created 2 keyword-based page for Metro Starcare 
3. Created 1 FAQ page for Metro Starcare 
4. Attended a meeting with Shanoob.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:10:21', 'updated_at' => '2026-06-20 13:10:21', 'deleted_at' => null],
            ['id' => 107, 'employee_id' => 8, 'date' => '2026-06-20', 'tasks_completed' => '1	NOSTALGIA	TOY LOLLIPOP CANDY
2	NOSTALGIA	MIXTURE CANDY
3	STARCARE	WELCOME POSTER DR. SREEVIDYA (EDIT)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:17:52', 'updated_at' => '2026-06-20 13:17:52', 'deleted_at' => null],
            ['id' => 108, 'employee_id' => 2, 'date' => '2026-06-20', 'tasks_completed' => '1.Completed thesay pharma updations in index page.
2.Tested tasali and given updations
3.Updated probim apis', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:21:46', 'updated_at' => '2026-06-20 13:21:46', 'deleted_at' => null],
            ['id' => 109, 'employee_id' => 6, 'date' => '2026-06-20', 'tasks_completed' => 'Nostalgia Toy Candy
nostalgia Alpenlibe 
Mostech Fifa Images', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:23:13', 'updated_at' => '2026-06-20 13:23:13', 'deleted_at' => null],
            ['id' => 110, 'employee_id' => 20, 'date' => '2026-06-20', 'tasks_completed' => '--updated candidate tracker
--updated employee photos in hrms
--condacted some of the short listed candidates
--attended team meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:35:39', 'updated_at' => '2026-06-20 13:35:39', 'deleted_at' => null],
            ['id' => 111, 'employee_id' => 5, 'date' => '2026-06-20', 'tasks_completed' => 'User Login & Registration Backend
Admin Category Backend Development
Admin Product Backend Development', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:37:21', 'updated_at' => '2026-06-20 13:37:21', 'deleted_at' => null],
            ['id' => 112, 'employee_id' => 9, 'date' => '2026-06-20', 'tasks_completed' => '-Share poster + link in Status & Discussion grou—City Nuts & City Lassi 
-Post -City Nuts 
-Manage Desighners 
-Take Approval posters & Share approved group 
-Sheet updation 
-Meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 13:41:39', 'updated_at' => '2026-06-20 13:41:39', 'deleted_at' => null],
            ['id' => 113, 'employee_id' => 4, 'date' => '2026-06-20', 'tasks_completed' => 'updations on tasali website', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 14:22:56', 'updated_at' => '2026-06-20 14:22:56', 'deleted_at' => null],
            ['id' => 114, 'employee_id' => 10, 'date' => '2026-06-20', 'tasks_completed' => '# Probim
- Tried to fix the project manager and team lead not displaying properly in project table
- Fixed working hours by fetching total worked hours and letting employees to mark time worked on each project according to that total working hours
- Fixed UI confirmation modal label / icon mismatch in Work From Home requests

# MOS HRMS
- Solved employee edit populating previous employee information (was redux caching issue)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 15:27:42', 'updated_at' => '2026-06-20 15:27:42', 'deleted_at' => null],
            ['id' => 115, 'employee_id' => 7, 'date' => '2026-06-20', 'tasks_completed' => 'Video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-20 22:15:27', 'updated_at' => '2026-06-20 22:15:27', 'deleted_at' => null],
            ['id' => 116, 'employee_id' => 6, 'date' => '2026-06-22', 'tasks_completed' => 'STARCARE ACHEVEMENT POSTER
CITYNUTS DUBAI IT
CITYLASSI DUBAI IT
MARSOOK PERSONAL PROFILE 2 PAGE EDIT
MAP DESIGN
MOSTECH FIFA POST
NIHAD BRW ANIIVERSARY', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:00:22', 'updated_at' => '2026-06-22 19:35:05', 'deleted_at' => null],
            ['id' => 117, 'employee_id' => 8, 'date' => '2026-06-22', 'tasks_completed' => '1	STARCARE	Pediatric Vaccine
2	MOSTECH	DUBAI IT
3	NOSTALGIA	DUBAI IT
4	HAMDA	IMAGE GENERATION 5', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:03:11', 'updated_at' => '2026-06-22 18:03:11', 'deleted_at' => null],
            ['id' => 118, 'employee_id' => 10, 'date' => '2026-06-22', 'tasks_completed' => '# Probim
- Fixed employees not fetching properly in employee management
- Fixed incorrectly displaying the team lead and project manager when creating project
- Fixed employee name and department not displaying in attendance page
- Fixed sidebar role issue
- Added organization 
- Added department and designation buttons in organization
- Fixed department & designation edit issue
- Solved UI issues in organization', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:07:33', 'updated_at' => '2026-06-22 18:07:33', 'deleted_at' => null],
            ['id' => 119, 'employee_id' => 3, 'date' => '2026-06-22', 'tasks_completed' => '1. Created 4 keyword-based content pages for Metro Starcare.
2. Developed 2 service page content for Metro Starcare and generated faq
3. Generated meta titles and meta descriptions for missing website pages.
4. Recheked the service page content
5. Generated Doctor schema', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:11:15', 'updated_at' => '2026-06-22 18:11:15', 'deleted_at' => null],
            ['id' => 120, 'employee_id' => 4, 'date' => '2026-06-22', 'tasks_completed' => 'Designing  and developing a professional, responsive website for ProBiz Knowledge Center with a modern corporate look aligned with the brand colors (Orange, Black, and White).', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:27:35', 'updated_at' => '2026-06-22 18:27:35', 'deleted_at' => null],
            ['id' => 121, 'employee_id' => 20, 'date' => '2026-06-22', 'tasks_completed' => '--updated employee details on hrms
--gave punch in and punch out to safeer and richard
--mail shaheera and mizba about the settlement
--post on LinkedIn about web designer intern vacancy', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 18:32:12', 'updated_at' => '2026-06-22 18:32:12', 'deleted_at' => null],
            ['id' => 122, 'employee_id' => 9, 'date' => '2026-06-22', 'tasks_completed' => '-Share poster + link in Status & Discussion group—City Nuts & City Lassi 
-Post -Mostech ,City Lassi & City Nuts
-Create contents 
-Manage desighners
-Share approved posters & Update Sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 19:00:00', 'updated_at' => '2026-06-22 19:00:00', 'deleted_at' => null],
            ['id' => 123, 'employee_id' => 21, 'date' => '2026-06-22', 'tasks_completed' => 'hiring poster 
city lassi poster rework (2)
5 image generation city lassi', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 19:01:44', 'updated_at' => '2026-06-22 19:01:44', 'deleted_at' => null],
            ['id' => 124, 'employee_id' => 5, 'date' => '2026-06-22', 'tasks_completed' => 'Designed the Astro Website Home Page.
Designed the About Page.
Designed the Course Page.
Designed the Contact Page.
Improved overall website layout and UI consistency across all pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 19:25:32', 'updated_at' => '2026-06-22 19:25:32', 'deleted_at' => null],
            ['id' => 125, 'employee_id' => 2, 'date' => '2026-06-22', 'tasks_completed' => '1.Done autyzone hostinger purchase
2.Hosted tasali
3.Assigned Jeevan and Albin tasks
4.Solved sidebar issues in roles.
5.Changed mobile number in mostech', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 19:40:20', 'updated_at' => '2026-06-22 19:40:20', 'deleted_at' => null],
            ['id' => 126, 'employee_id' => 7, 'date' => '2026-06-22', 'tasks_completed' => 'Two video corrections, one video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-22 22:15:16', 'updated_at' => '2026-06-22 22:15:16', 'deleted_at' => null],
            ['id' => 127, 'employee_id' => 10, 'date' => '2026-06-23', 'tasks_completed' => '# Probim
- Fixed project manager and team lead not displaying in project assignmanet view modal
- Added working hours in attendance page
- Created a new page for viewing each project working hours each day
- Fixed UI issues in project assignment
- Solved edit / delete of project assignments
- Created a page for viewing attendance requests for admin
- Implemented API and added approve / reject feature for attendance requests for admin
- Merged everything to main', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:00:59', 'updated_at' => '2026-06-23 18:00:59', 'deleted_at' => null],
            ['id' => 128, 'employee_id' => 8, 'date' => '2026-06-23', 'tasks_completed' => '1	CITY NUTS	VIDEO IMAGE GENERATION (5)
2	HAMDA	BLACKBASE CONTAINER
3	CITY NUTS	TV 936x520
4	CITY NUTS	TV 936x520', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:02:06', 'updated_at' => '2026-06-23 18:02:06', 'deleted_at' => null],
            ['id' => 129, 'employee_id' => 6, 'date' => '2026-06-23', 'tasks_completed' => 'SEED IMAGE CITYNUTS 5
HAMDA MICROWAVE CONTAINER
HAMDA ALUMINIUM CONTAINER
CITYNUT ANIMATION IMAGE
CITYNUTS ANIMATION IMAGE', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:06:27', 'updated_at' => '2026-06-23 18:06:27', 'deleted_at' => null],
            ['id' => 130, 'employee_id' => 3, 'date' => '2026-06-23', 'tasks_completed' => '1. Created 3 keyword-focused pages for Metro Starcare.
2. Created 1 service page and FAQ content for Metro Starcare.
3. Developed content for the Metro Starcare homepage.
4. Prepared the month-end SEO detailed report (Pending).
5. Analyzed GSC and GA4 data for TheSay Pharma.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:10:38', 'updated_at' => '2026-06-23 18:10:38', 'deleted_at' => null],
            ['id' => 131, 'employee_id' => 5, 'date' => '2026-06-23', 'tasks_completed' => 'Fixed responsiveness issues on the Atrio website.
Updated website content in multiple sections.
Modified and improved some design elements.
Performed UI adjustments for a better user experience.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:11:44', 'updated_at' => '2026-06-23 18:11:44', 'deleted_at' => null],
            ['id' => 132, 'employee_id' => 4, 'date' => '2026-06-23', 'tasks_completed' => 'Develop and implement the ProBiz India website, including page creation, responsive UI design, content integration, and functionality enhancements. Make required design modifications, content updates, bug fixes, performance optimizations, and ensure the website is fully responsive and ready for deployment.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:12:12', 'updated_at' => '2026-06-23 18:12:12', 'deleted_at' => null],
            ['id' => 133, 'employee_id' => 2, 'date' => '2026-06-23', 'tasks_completed' => '1.Uploaded thesay pharma banner video and home page contents.
2.Uploaded Autyzone file in client\'s server.
3.Verfied probiz and atrio websites.
4.Solved project management and project assignment issues in probim.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:16:18', 'updated_at' => '2026-06-23 18:16:18', 'deleted_at' => null],
            ['id' => 134, 'employee_id' => 21, 'date' => '2026-06-23', 'tasks_completed' => 'falooda image generation - 5
motion graphics 28 sec video', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:21:44', 'updated_at' => '2026-06-23 18:21:44', 'deleted_at' => null],
            ['id' => 135, 'employee_id' => 9, 'date' => '2026-06-23', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City Nuts 
-Posting Video -City lassi & Hamda 
-Upload posters City lassi & City nuts -Report 
- create content 
-website testing -Artio 
-Manage desighner', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:40:34', 'updated_at' => '2026-06-23 18:40:34', 'deleted_at' => null],
            ['id' => 136, 'employee_id' => 20, 'date' => '2026-06-23', 'tasks_completed' => '—send confidentiality agreement , holiday handbook and bank acc details mail to richard
—enter richard punch in details
—send email to mizba and shaheera about the settlement 
— call some of the performance marketer candidates to get their details and share it to the team group', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 18:42:38', 'updated_at' => '2026-06-23 18:42:38', 'deleted_at' => null],
            ['id' => 137, 'employee_id' => 7, 'date' => '2026-06-23', 'tasks_completed' => '1. Video editing city nuts
2. Video editing city nuts
3. corrections', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-23 22:03:01', 'updated_at' => '2026-06-23 22:03:01', 'deleted_at' => null],
            ['id' => 138, 'employee_id' => 8, 'date' => '2026-06-24', 'tasks_completed' => '1	MOSTECH	HEALTHCARE
2	CITY NUTS	TV 936x520
3	CITY NUTS	TV 936x520
4	HAMDA	PLASTIC BAG
5	HAMDA	FAST FOOD PRODUCTS', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:04:56', 'updated_at' => '2026-06-24 18:04:56', 'deleted_at' => null],
            ['id' => 139, 'employee_id' => 6, 'date' => '2026-06-24', 'tasks_completed' => 'Hamda aluminium container  
citynuts seed motion image
citynuts nuts packet motion image
citynut kunafa motion image
hamda heavy dutycup

marsook profil edit
citynuts tv edit', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:06:19', 'updated_at' => '2026-06-24 18:06:19', 'deleted_at' => null],
            ['id' => 140, 'employee_id' => 4, 'date' => '2026-06-24', 'tasks_completed' => '• Completed the development of the ProBiz India website and shared it with the client for review and feedback.

• Working  on MetroStarCare website SEO by resolving reported issues and adding website content.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:06:56', 'updated_at' => '2026-06-24 18:06:56', 'deleted_at' => null],
            ['id' => 141, 'employee_id' => 3, 'date' => '2026-06-24', 'tasks_completed' => '1. Created 5 blog contents for the TheSay Pharma website.
2. Researched high DA blog submission websites for backlink submission 
3. Coordinated with Anu and Albin regarding Metro-related tasks.
4. Conducted a re-audit of the Metro Star Care 
5. Fath creative website Re-audited', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:08:58', 'updated_at' => '2026-06-24 18:08:58', 'deleted_at' => null],
            ['id' => 142, 'employee_id' => 5, 'date' => '2026-06-24', 'tasks_completed' => 'Tasks Completed
Fixed issues and bugs in the Atrio Website.
Tested the complete HRMS website, identified bugs, and fixed them.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:15:01', 'updated_at' => '2026-06-24 18:15:01', 'deleted_at' => null],
            ['id' => 143, 'employee_id' => 10, 'date' => '2026-06-24', 'tasks_completed' => '# Probim
- Added new structure for salary structure in onboarding
- Fixed react icon component error in onboarding
- Created a payroll list page with add / edit / delete options
- Fixed attendance requests page not loading
- Added salary package api and fetch real packages and shown in onboarding salary structure
- Fixed errors in saving new salary structure in onboarding
- Added new salary structure in viewing employee details', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:18:07', 'updated_at' => '2026-06-24 18:18:07', 'deleted_at' => null],
            ['id' => 144, 'employee_id' => 21, 'date' => '2026-06-24', 'tasks_completed' => 'Falooda motion graphics (tv)
Boba reel', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:41:24', 'updated_at' => '2026-06-24 18:41:24', 'deleted_at' => null],
            ['id' => 145, 'employee_id' => 9, 'date' => '2026-06-24', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts & City lassi 
-probiz web testing 
-Report poster uploading -Hamda & Noor 
-City Nut video posting 
-Share approved poster & Update sheet 
-Fath posting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:42:12', 'updated_at' => '2026-06-24 18:42:12', 'deleted_at' => null],
            ['id' => 146, 'employee_id' => 20, 'date' => '2026-06-24', 'tasks_completed' => '—send email to safeer regarding employment information form
—send email to salman regarding employee information form and confidentiality agreement 
- call some of the performance marketer candidates to het their details and share them in team group 
—scheduled client meeting and graphical designer meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 18:42:33', 'updated_at' => '2026-06-24 18:42:33', 'deleted_at' => null],
            ['id' => 147, 'employee_id' => 2, 'date' => '2026-06-24', 'tasks_completed' => '1.Completed salary package management in probim.
2.Updated nameservers of fath.
3.Updated Autyzone code
4.Given metro seo to Albin
5.Meeting of WAM
6.Updated fath page corrections', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 19:09:13', 'updated_at' => '2026-06-24 19:09:13', 'deleted_at' => null],
            ['id' => 148, 'employee_id' => 7, 'date' => '2026-06-24', 'tasks_completed' => 'Video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 23:40:53', 'updated_at' => '2026-06-24 23:40:53', 'deleted_at' => null],
            ['id' => 149, 'employee_id' => 21, 'date' => '2026-06-25', 'tasks_completed' => 'boba reel rework 
city nuts poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 14:00:10', 'updated_at' => '2026-06-25 14:00:10', 'deleted_at' => null],
            ['id' => 150, 'employee_id' => 8, 'date' => '2026-06-25', 'tasks_completed' => '1	MOSTECH	HEALTHCARE (EDIT)
2	CITY NUTS	DATES
3	CITY NUTS	CASHEW BBQ
4	STARCARE	DR. YASHWANTH (EDIT)
5	CITY NUTS	DRY CHERRY', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:02:25', 'updated_at' => '2026-06-25 18:02:25', 'deleted_at' => null],
            ['id' => 151, 'employee_id' => 6, 'date' => '2026-06-25', 'tasks_completed' => 'MOSTECH COMPANY PROFILE POST
THESAY BONE CANCER DAY
CITYNUTS MAKAHANA
CITYNUTS FIFA WATCHING
CITYNUTS  REGULAR SNACK VS CITYNUTS
CITYNUTS PEANUTS
STARCARE DR POST', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:06:32', 'updated_at' => '2026-06-25 18:06:32', 'deleted_at' => null],
            ['id' => 152, 'employee_id' => 3, 'date' => '2026-06-25', 'tasks_completed' => '1. Coordinated with Albin on Metro Starcare on-page corrections 
2. Rechecked the uploaded content 
3. Tracked current keyword positions for Metro Starcare
4. Conducted a re-audit in SEMrush.
5. Thesay pharma 2 blog page content creation', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:10:31', 'updated_at' => '2026-06-25 18:10:31', 'deleted_at' => null],
            ['id' => 153, 'employee_id' => 5, 'date' => '2026-06-25', 'tasks_completed' => 'Fixed some bug  Probim project.
Worked on Leave Management module', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:19:14', 'updated_at' => '2026-06-25 18:19:14', 'deleted_at' => null],
            ['id' => 154, 'employee_id' => 4, 'date' => '2026-06-25', 'tasks_completed' => '1. Metro Star Care: Resolved SEO issues and Added website content to improve search engine performance and overall site quality.

2. TheSay Pharma: Created SEO-friendly content and developed new website page', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:32:34', 'updated_at' => '2026-06-25 18:32:34', 'deleted_at' => null],
            ['id' => 155, 'employee_id' => 9, 'date' => '2026-06-25', 'tasks_completed' => '-Share poster + link in Status & Discussion group— City Nuts 
-Hamda & Noor Posting 
-Report posters upload -Starcare & Nostalgia
-Content create -Mostech', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 18:35:26', 'updated_at' => '2026-06-25 18:36:32', 'deleted_at' => null],
            ['id' => 156, 'employee_id' => 20, 'date' => '2026-06-25', 'tasks_completed' => '—scheduled interviews for performance marketer position with shanoob and nihad
—send email to accounts about mizba settlement 
—update candidate tracker', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 19:00:32', 'updated_at' => '2026-06-25 19:00:32', 'deleted_at' => null],
            ['id' => 157, 'employee_id' => 10, 'date' => '2026-06-25', 'tasks_completed' => '# Probim
- Fixed salary component addition in employee details page
- Correctly displayed the salary structure in employee details
- Implemented payroll listing API and fixed the errors that followed.
- Created pages for view / edit payroll
- Fixed automatically populating employee on fresh load in add payroll
- Fetched real packages from API for payroll
- Removed save step API calls for UI change

# Metrostarcare
- Uploaded the files provided to hostinger', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 19:45:50', 'updated_at' => '2026-06-25 19:45:50', 'deleted_at' => null],
            ['id' => 158, 'employee_id' => 2, 'date' => '2026-06-25', 'tasks_completed' => '1.Done probim payroll api updations.
2.Done thesay pharma page uploading', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 22:00:25', 'updated_at' => '2026-06-25 22:00:25', 'deleted_at' => null],
            ['id' => 159, 'employee_id' => 7, 'date' => '2026-06-25', 'tasks_completed' => 'Correction', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-25 23:07:16', 'updated_at' => '2026-06-25 23:07:16', 'deleted_at' => null],
            ['id' => 160, 'employee_id' => 8, 'date' => '2026-06-26', 'tasks_completed' => '1	MOSTECH	SOCIAL MEDIA DAY
2	CITY NUTS	WEEKEND POSTER 2 - PURE GOODNESS
3	MOSBIZ	Got a Business Idea?
4	MOSBIZ	RELOCATING', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:07:34', 'updated_at' => '2026-06-26 18:07:34', 'deleted_at' => null],
            ['id' => 161, 'employee_id' => 3, 'date' => '2026-06-26', 'tasks_completed' => '1. Created content for the Sevoflurane product page and blog page TheSay Pharma 
2. Checked 2 Pharma website pages and requested indexing GSC
3. Created the SEO report outline for Metro Starcare
4. Requested indexing for newly created Metro Starcare pagesin GSC
5. Submitted the updated sitemap file for Metro Starcare and thesaypharma', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:07:43', 'updated_at' => '2026-06-26 18:07:43', 'deleted_at' => null],
            ['id' => 162, 'employee_id' => 6, 'date' => '2026-06-26', 'tasks_completed' => 'MOSBIZ BUSINESS SETUP
MOSBIZ FREELANCE VISA
MOSBIZ FAMILY VISA UAE
MOSBIZ DREAM CAFTERIA
CITYNUTE WEEKEND POSTER 1
CITYNUTS WEEKEND POSTER 2', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:24:00', 'updated_at' => '2026-06-26 18:24:00', 'deleted_at' => null],
            ['id' => 163, 'employee_id' => 9, 'date' => '2026-06-26', 'tasks_completed' => '-Content creation-Mosbiz 
-Share poster + link in Status & Discussion group -City Lassi 
-Hamda ,Mostech , Fath posting 
-Share Approved posters in the Approved group & Update sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:32:29', 'updated_at' => '2026-06-26 18:32:29', 'deleted_at' => null],
            ['id' => 164, 'employee_id' => 5, 'date' => '2026-06-26', 'tasks_completed' => '* Developed the Admin Product Backend for the City Nuts project.
* Integrated the backend APIs into the Admin Product Page.
* Developed backend functionality for User Login, User Signup, and Forgot Password.
* Implemented the authentication features on the frontend.
* Developed and integrated Home Page APIs with the backend.
* Tested the implemented features and verified API integration.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:33:38', 'updated_at' => '2026-06-26 18:33:38', 'deleted_at' => null],
            ['id' => 165, 'employee_id' => 20, 'date' => '2026-06-26', 'tasks_completed' => '—updated candidate tracker
—updated employees email in drive
—call some of the web development interns to get their details
—checked June attendance sheet and sorted', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:38:10', 'updated_at' => '2026-06-26 18:38:10', 'deleted_at' => null],
            ['id' => 166, 'employee_id' => 21, 'date' => '2026-06-26', 'tasks_completed' => '3d modelling', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 18:52:59', 'updated_at' => '2026-06-26 18:52:59', 'deleted_at' => null],
            ['id' => 167, 'employee_id' => 2, 'date' => '2026-06-26', 'tasks_completed' => '1.Completed payroll management, testing is pending.
2.Updated pharma files in server
3.Updated metro files in server
4.Updated attendance report api in mostech
5.Given curve ftp to Safreena
6.Updated Footer UI changes in pharma', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 19:25:53', 'updated_at' => '2026-06-26 19:25:53', 'deleted_at' => null],
            ['id' => 168, 'employee_id' => 10, 'date' => '2026-06-26', 'tasks_completed' => '# Probim
- Changed UI of payroll and implemented APIs to fetch certain datas
- Tested and fixed bugs
- Implemented APIs for edit / delete / view payroll
- fetched real data for viewing payroll

# Mostech
- Fixed attendance report routing issue 
- Fixed working hours not shown in attendance report', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 20:17:38', 'updated_at' => '2026-06-26 20:17:38', 'deleted_at' => null],
            ['id' => 169, 'employee_id' => 4, 'date' => '2026-06-26', 'tasks_completed' => '1.Completed SEO updates for the Metro Star Care website.
2.Created and updated new page for TheSay Pharma website.
3.website updates for the ProBiz website.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 22:07:44', 'updated_at' => '2026-06-26 22:07:44', 'deleted_at' => null],
            ['id' => 170, 'employee_id' => 7, 'date' => '2026-06-26', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video edit editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-26 23:12:35', 'updated_at' => '2026-06-26 23:12:35', 'deleted_at' => null],
            ['id' => 171, 'employee_id' => 10, 'date' => '2026-06-27', 'tasks_completed' => '# Probim
- Added pages for Onboarding
- Created modals and components related to onboarding

# Mostech
- Fixed attendance report some columns not displaying properly
- Added Date range in report (today, this week, and more)
- Implemented full data export along with current page export', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 11:31:08', 'updated_at' => '2026-06-27 11:31:08', 'deleted_at' => null],
            ['id' => 172, 'employee_id' => 8, 'date' => '2026-06-27', 'tasks_completed' => '1	MOSBIZ	Got a Business Idea? (EDIT)
2	MOSBIZ	Ready for Your UAE Adventure?
3	MOSBIZ	EXPLORE THE UAE
4	MOSBIZ	Police clearance Certificate', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:01:34', 'updated_at' => '2026-06-27 13:01:34', 'deleted_at' => null],
            ['id' => 173, 'employee_id' => 6, 'date' => '2026-06-27', 'tasks_completed' => 'MOSBIZ FREEZONE BUSINESS
ATTESTATION SERVICE
LEAGAL TRANSLATION SERVICE', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:04:13', 'updated_at' => '2026-06-27 13:04:13', 'deleted_at' => null],
            ['id' => 174, 'employee_id' => 9, 'date' => '2026-06-27', 'tasks_completed' => '-Content creation -Mosbiz 
-Share poster + link in Status & Discussion group -City Nuts 
-Video Posting -City Nuts & City Lassi 
-Posting poster -Mosbiz ,Hamda ,Noor 
-Meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:08:35', 'updated_at' => '2026-06-27 13:08:35', 'deleted_at' => null],
            ['id' => 175, 'employee_id' => 3, 'date' => '2026-06-27', 'tasks_completed' => '1. Attended weekend meeting
2. Created content for Metro Star Care website
3. Analyzed Fath Creative GSC and GA4 data
4. Conducted SEO audit for Fath Creative website', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:09:27', 'updated_at' => '2026-06-27 13:09:27', 'deleted_at' => null],
            ['id' => 176, 'employee_id' => 4, 'date' => '2026-06-27', 'tasks_completed' => '1.Saturday Meeting Session: Attended the weekly Saturday meeting session.


ProBiz  Website: Updated website images, verified their display across pages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:30:58', 'updated_at' => '2026-06-27 13:30:58', 'deleted_at' => null],
            ['id' => 177, 'employee_id' => 20, 'date' => '2026-06-27', 'tasks_completed' => '— attended weekend meeting
—call web development inter to get their details', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 13:39:24', 'updated_at' => '2026-06-27 13:39:24', 'deleted_at' => null],
            ['id' => 178, 'employee_id' => 5, 'date' => '2026-06-27', 'tasks_completed' => 'probim fix some bugs in payroll', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 16:01:23', 'updated_at' => '2026-06-27 16:01:23', 'deleted_at' => null],
            ['id' => 179, 'employee_id' => 2, 'date' => '2026-06-27', 'tasks_completed' => '1.Meeting done.
2.Done updations in the payroll modules apis', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 18:29:49', 'updated_at' => '2026-06-27 18:29:49', 'deleted_at' => null],
            ['id' => 180, 'employee_id' => 7, 'date' => '2026-06-27', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-27 22:05:08', 'updated_at' => '2026-06-27 22:05:08', 'deleted_at' => null],
            ['id' => 181, 'employee_id' => 5, 'date' => '2026-06-28', 'tasks_completed' => 'Do some working in payroll overtime and summary', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-28 16:30:21', 'updated_at' => '2026-06-28 16:30:21', 'deleted_at' => null],
            ['id' => 182, 'employee_id' => 8, 'date' => '2026-06-29', 'tasks_completed' => '1	STARCARE	WELCOME POSTER DR. YASHWANTH (EDIT)
2	MOSBIZ	Every PRO SERVICE
3	CITY LESSI	BUTTER AVIL MILK
4	CITY LESSI	Avocado dates milk shake
5	CITY LESSI	Blueberry Falooda
6	CITY NUTS	DRY GINGER
7	CITY NUTS	Anbara Dates
8	CITY NUTS	Dry Pomelo', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:02:51', 'updated_at' => '2026-06-29 18:02:51', 'deleted_at' => null],
            ['id' => 183, 'employee_id' => 6, 'date' => '2026-06-29', 'tasks_completed' => 'CITYLASSI 3 SHAKE POST
CITYLASSI REDVELVET SUBDAE
CITYLASSI PISTACHIO ICECREAM BOBA
CITYNUTS SLIDE POST (4)
 LOGO LOTTERY', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:05:21', 'updated_at' => '2026-06-29 18:05:21', 'deleted_at' => null],
            ['id' => 184, 'employee_id' => 3, 'date' => '2026-06-29', 'tasks_completed' => '1. Conducted keyword research using Ubersuggest
2. Performed a detailed audit of website navbar pages using Ubersuggest
3. Analyzed competitor websites and researched competitor keywords
4. GMB profile optimization for MetroStarCare
5. Coordinated with Albin for MetroStarCare blog creation and content updates
6. Generated breadcrumb schema for 15 MetroStarCare pages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:06:19', 'updated_at' => '2026-06-29 18:06:19', 'deleted_at' => null],
            ['id' => 185, 'employee_id' => 5, 'date' => '2026-06-29', 'tasks_completed' => '* Designed the UI for a lottery website.
* Set up the React project folder structure.
* Designed the Hero section.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:19:01', 'updated_at' => '2026-06-29 18:19:01', 'deleted_at' => null],
            ['id' => 186, 'employee_id' => 4, 'date' => '2026-06-29', 'tasks_completed' => '1.Wadi Al Manar Website Development – Started the development and creation of the Wadi Al Manar website, including page structure and initial design implementation.

2.MetroStarCare Website – Created the new blog page, resolved W3C validation errors, and added appropriate schema markup to the newly created content pages', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:28:35', 'updated_at' => '2026-06-29 18:28:35', 'deleted_at' => null],
            ['id' => 187, 'employee_id' => 10, 'date' => '2026-06-29', 'tasks_completed' => '# Probim
- Made Salary packages editable in step 2 of payroll
- Changed type of overtime amount from number to text with decimal input
- Changed style of conversion rates updating fields
- Implemented converting salary API
- Made type HR to edit and delete payroll
- Fixed routing issue for type employee
- Integrated stats API for fetching payroll stats
- Integrated sent payslip API and tested the same
- Updated summary cards style in payroll addition
- Integrated download API to download payslip
- Restyled Edit Payroll to match Add payroll screen
- Tested all screens and functionalities are working', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:29:47', 'updated_at' => '2026-06-29 18:29:47', 'deleted_at' => null],
            ['id' => 188, 'employee_id' => 9, 'date' => '2026-06-29', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City Nuts 
-City lassi video posting 
-Mostech & Mosbiz posting -Linkdin & Insta
-Monthly report', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 18:43:04', 'updated_at' => '2026-06-29 18:43:04', 'deleted_at' => null],
            ['id' => 189, 'employee_id' => 20, 'date' => '2026-06-29', 'tasks_completed' => '—made attendence report
—scheduled second call interview for performance marketer vacancy 
—send initial offer details mail to fadil
—send rejection mail', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 19:01:57', 'updated_at' => '2026-06-29 19:01:57', 'deleted_at' => null],
            ['id' => 190, 'employee_id' => 2, 'date' => '2026-06-29', 'tasks_completed' => '1.Api for generate payroll pdf
2.Api to send paysip mail
3.APi to get the payroll stats.
4.Fixed payslip pdf issue
5.Given task to Albin, Jeevan and Fidha', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-29 19:26:13', 'updated_at' => '2026-06-29 19:26:13', 'deleted_at' => null],
            ['id' => 191, 'employee_id' => 4, 'date' => '2026-06-30', 'tasks_completed' => '1.Updating the design of the Wadi Al Manar website.

2.Completed the creation of blog pages, resolved W3C validation errors, added Breadcrumb schema to the newly created pages, and created new service detail pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 13:13:26', 'updated_at' => '2026-06-30 13:13:26', 'deleted_at' => null],
            ['id' => 192, 'employee_id' => 6, 'date' => '2026-06-30', 'tasks_completed' => 'LOTERY LOGO
LOTTERY LOGO 2
MOSTECH DP POSTER 1 (15)
NOSTALGIA MUNCH
NOSTALGIA CLAP CLAP CANDY', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:03:16', 'updated_at' => '2026-06-30 18:03:16', 'deleted_at' => null],
            ['id' => 193, 'employee_id' => 3, 'date' => '2026-06-30', 'tasks_completed' => '1. Prepared the SEO report summary and next month SEO plan.
2. Checked review flagging status and reviewed methods for adding Q&A in the Google Business Profile.
3. Created backlinks for Metro Star Care on high-authority websites.
4. Rechecked developer-side on-page SEO corrections and coordinated with Anu 
5. GSC,GA4 Data checked, generated blog schema and breadcrumb for metro starcare
6. Attended a meeting with Shanoob.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:07:01', 'updated_at' => '2026-06-30 18:07:01', 'deleted_at' => null],
            ['id' => 194, 'employee_id' => 8, 'date' => '2026-06-30', 'tasks_completed' => '1	CITY NUTS	DRY KIWI
2	NOSTALGIA	sesame candy
3	NOSTALGIA	lollipop
4	NOSTALGIA	UMBERLLA CANDY
5	NOSTALGIA	CHOKI CHOKI
6	STARCARE	LASER TREATMENTS', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:08:51', 'updated_at' => '2026-06-30 18:08:51', 'deleted_at' => null],
            ['id' => 195, 'employee_id' => 10, 'date' => '2026-06-30', 'tasks_completed' => '# Mostech
- Added overtime column in attendance report and also in pdf report

# Probim
- Activate leave in dev branch
- Display al leave types in leave allocation
- Fixed:
	- leave allocation updation API
	- leave allocation not viewing properly
	- leave types fetching error in request leave for employees
	- leave request submission by updating the request payload
	- leave session (half day, full day) not in request payload
- Pushed latest code to dev branch
- Tested leave management and my leaves in employees', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:15:51', 'updated_at' => '2026-06-30 18:15:51', 'deleted_at' => null],
            ['id' => 196, 'employee_id' => 9, 'date' => '2026-06-30', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City Nuts 
-Posting -Hamda ,Mostech ,Mosbiz ,& Fath
-Monthly Report', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:41:12', 'updated_at' => '2026-06-30 18:41:12', 'deleted_at' => null],
            ['id' => 197, 'employee_id' => 5, 'date' => '2026-06-30', 'tasks_completed' => 'Designed and developed the frontend UI for the Lottery Website.
Worked on homepage layout structure and visual improvements.
Refined design elements, spacing, and user interface components.
Improved overall user experience and responsiveness of the frontend.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:43:43', 'updated_at' => '2026-06-30 18:43:43', 'deleted_at' => null],
            ['id' => 198, 'employee_id' => 2, 'date' => '2026-06-30', 'tasks_completed' => '1.Leave Api of Probim
2.Metrostarcare File uplaoding
3.Metrostarcare htacces and schema updations
4.Checked lottery and wam website', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 18:58:49', 'updated_at' => '2026-06-30 18:58:49', 'deleted_at' => null],
            ['id' => 199, 'employee_id' => 20, 'date' => '2026-06-30', 'tasks_completed' => '— made offer letter for fadil
— sort overtime for each employee
—attended meeting with shanoob
—payslip generate', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 19:05:13', 'updated_at' => '2026-06-30 19:05:13', 'deleted_at' => null],
            ['id' => 200, 'employee_id' => 7, 'date' => '2026-06-30', 'tasks_completed' => 'Video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-30 22:56:01', 'updated_at' => '2026-06-30 22:56:01', 'deleted_at' => null],
            ['id' => 201, 'employee_id' => 8, 'date' => '2026-07-01', 'tasks_completed' => '1	CITY LESSI	Avocado dates milk shake (EDIT)
2	STARCARE	LASER TREATMENTS (edit)
3	CITY NUTS	WEEKEND POSTER 1 - SNACK SMART
4	CITY NUTS	DRY GUAVA BENEFIT
5	THE SAY PHARMA	World IVF Day-July 25
6	THE SAY PHARMA	World Hepatitis Day
7	STARCARE	LASER TREATMENTS A5 (2)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:01:24', 'updated_at' => '2026-07-01 18:01:24', 'deleted_at' => null],
            ['id' => 202, 'employee_id' => 6, 'date' => '2026-07-01', 'tasks_completed' => 'MOSTECH WELCOME POST
CITYLASSI FERRERO ROCHER MILKSHAKE
CITYNUTS BENEFIT POST- MAKAHAN
CITYNUTS BENEFIT POST- HAZELNUT
NOSTALGIA THAEN MITTAI
NOSTALGIA CANDY POST
THESASY SPECIAL DAYS (2)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:04:24', 'updated_at' => '2026-07-01 18:04:24', 'deleted_at' => null],
            ['id' => 203, 'employee_id' => 3, 'date' => '2026-07-01', 'tasks_completed' => '1. Created the monthly SEO report for Metro Starcare.
2. Analyzed website performance using GSC and GA4.
3. Tracked keyword position changes. 
4. Created backlinks from 14 (High DA) websites.
5. Prepared May–June SEO work report.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:05:55', 'updated_at' => '2026-07-01 18:05:55', 'deleted_at' => null],
            ['id' => 204, 'employee_id' => 2, 'date' => '2026-07-01', 'tasks_completed' => '1.Solved login isseu in probim and mostech.
2.Leaves api in probim updations.
3.Tested probiz, wam, atrio
4.Meeting with probim team', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:18:41', 'updated_at' => '2026-07-01 18:18:41', 'deleted_at' => null],
            ['id' => 205, 'employee_id' => 10, 'date' => '2026-07-01', 'tasks_completed' => '# Probim
- Change layout and style of leave request page of employees
- Test leave page working properly
- Had a meeting with PROBIM clients and noted UI changes
- Changed the attendance record page to calendar view and show status using color badges
- Changed the attendance report page listing, add a calendar and total project working ours in each page
- Removed similar looking graphs from dashboard and added a hours spent for each project graph
- Added navigation to quick data stats card in dashboard', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:24:13', 'updated_at' => '2026-07-01 18:24:13', 'deleted_at' => null],
            ['id' => 206, 'employee_id' => 21, 'date' => '2026-07-01', 'tasks_completed' => 'nostalgia poster 
bobo reel edit 
starcare post edit 
doctor\'s day poster 2 options 
city nuts poster 2 options', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:28:13', 'updated_at' => '2026-07-01 18:28:13', 'deleted_at' => null],
            ['id' => 207, 'employee_id' => 4, 'date' => '2026-07-01', 'tasks_completed' => 'ProBiz Website Design Updation – Updated the overall website design by improving the UI/UX, refining page layouts, enhancing responsiveness, and creating a more modern and user-friendly interface.
Wadi Al Manar Website Design Updation – Continued enhancing the website design with improved layouts, visual elements, styling, responsiveness, and user experience across key pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:28:50', 'updated_at' => '2026-07-01 18:28:50', 'deleted_at' => null],
            ['id' => 208, 'employee_id' => 5, 'date' => '2026-07-01', 'tasks_completed' => '• Updated website content and redesigned the hero section for the Atrio website.

• Added new content and improved the overall presentation of the Atrio website.

• Updated features and functionality on the Lottery website.

• Resolved identified bugs and fixed responsive design issues across different screen sizes.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 18:35:39', 'updated_at' => '2026-07-01 18:35:39', 'deleted_at' => null],
            ['id' => 209, 'employee_id' => 9, 'date' => '2026-07-01', 'tasks_completed' => '-Posting -City Nuts ,City Lassi ,& mosbiz
-Share poster + link in Status & Discussion group -City Lassi & City Nuts 
-Share Approved posters in the Approved group & update sheet 
-City lassi video content', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 19:00:31', 'updated_at' => '2026-07-01 19:00:31', 'deleted_at' => null],
            ['id' => 210, 'employee_id' => 20, 'date' => '2026-07-01', 'tasks_completed' => '--payslip generated
--attended meetings
--email fida,jeevan,albin about probation period ending and salary incriment
--email termination letter to fadil', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 19:35:27', 'updated_at' => '2026-07-01 19:35:27', 'deleted_at' => null],
            ['id' => 211, 'employee_id' => 7, 'date' => '2026-07-01', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video edit editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 23:17:26', 'updated_at' => '2026-07-01 23:17:26', 'deleted_at' => null],
            ['id' => 212, 'employee_id' => 8, 'date' => '2026-07-02', 'tasks_completed' => '1	CITY NUTS	FLYER
2	STARCARE	LASER TREATMENTS A5 (EDIT)
3	THE SAY PHARMA	World IVF Day-July 25 (EDIT)
4	THE SAY PHARMA	World Hepatitis Day (EDIT)
5	CITY NUTS	TV 936x520 (EDIT)
6	CITY NUTS	TV 936x520 (EDIT)
7	CITY NUTS	TV 936x520 (EDIT)
8	CITY NUTS	TV 936x520 (EDIT)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:03:19', 'updated_at' => '2026-07-02 18:03:19', 'deleted_at' => null],
            ['id' => 213, 'employee_id' => 3, 'date' => '2026-07-02', 'tasks_completed' => '1. On-page SEO corrections for the Fath Creative website.
2. Coordinated with Anu Thesay pharma, Fath Creative project updates.
3. Tracked the current keyword rankings across 4 target locations. Several keywords showed ranking improvements.
4. Conducted additional keyword research based on the client\'s requirement for POSM-related activities using Ubersuggest.
5. Created 14 new backlinks for the Fath Creative website
6. Probim seo strategy analysed', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:07:12', 'updated_at' => '2026-07-02 18:09:19', 'deleted_at' => null],
            ['id' => 214, 'employee_id' => 6, 'date' => '2026-07-02', 'tasks_completed' => 'CITYNUTS 2 PAGE PRODUCT FLYER
CITYLASSI FLYER
THEASAY SUMMER
MARSOOK B PROFILE EDITS', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:10:15', 'updated_at' => '2026-07-02 18:10:15', 'deleted_at' => null],
            ['id' => 215, 'employee_id' => 10, 'date' => '2026-07-02', 'tasks_completed' => '# Probim
- Fetch and display correct employee id in project assignments page
- Made employee id in edit employee editable
- Made payroll start and end date change according to the month and year selected
- Redesign dashboard with more graphs and remove unnecessary sections
- Added selection in salary packages and add the same in request payload
- Fixed attendance route problem', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:26:53', 'updated_at' => '2026-07-02 18:26:53', 'deleted_at' => null],
            ['id' => 216, 'employee_id' => 21, 'date' => '2026-07-02', 'tasks_completed' => '9 danglers
city nuts weekend poster edit
mostech connect 2026 poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:37:10', 'updated_at' => '2026-07-02 18:37:10', 'deleted_at' => null],
            ['id' => 217, 'employee_id' => 20, 'date' => '2026-07-02', 'tasks_completed' => '--email employee payslips to accounts
--email amc extension pdf to a client
--do follow ups on some projects
--attended meetings', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:40:57', 'updated_at' => '2026-07-02 18:40:57', 'deleted_at' => null],
            ['id' => 218, 'employee_id' => 9, 'date' => '2026-07-02', 'tasks_completed' => '-Share poster + link in Status & Discussion group -city nuts 
-Share Approved posters in the Approved group 
-Update tracking sheet 
-schedule poster 
-Content create 
-manage desighners', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 18:42:08', 'updated_at' => '2026-07-02 18:42:08', 'deleted_at' => null],
            ['id' => 219, 'employee_id' => 2, 'date' => '2026-07-02', 'tasks_completed' => '1. Fixed the Attendance Index API response.
2. Shared the request structure for the Work From Home (WFH) API.
3. Corrected the payroll calculation issue.
4. Developed an API to fetch employees\' monthly hours worked on a project.
5. Updated the Employee API to accept `employee_id` from the request payload during updates.
6. Added content to the Sevoflurane page.
7. Fixed W3C validation errors on the FATH website and added Video Schema to the homepage.
8. Reviewed the WAM website and shared the required updates with Albin.
9. Reviewed the SSV Lottery website and shared the required updates with Jeevan.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 19:33:25', 'updated_at' => '2026-07-02 19:33:25', 'deleted_at' => null],
            ['id' => 220, 'employee_id' => 4, 'date' => '2026-07-02', 'tasks_completed' => 'Wadi Al Manar new service detail pages creation and design changes', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-02 20:43:17', 'updated_at' => '2026-07-02 20:43:17', 'deleted_at' => null],
            ['id' => 221, 'employee_id' => 5, 'date' => '2026-07-02', 'tasks_completed' => '* Made frontend UI improvements and implemented design changes for a better user experience.
* Designed and developed the Admin Login UI.
* Implemented backend logic and integrated APIs for the Admin Login functionality.
* Developed the Admin Add, Edit, and Delete user interfaces.
* Integrated APIs for Add, Edit, and Delete operations in the admin panel.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 08:55:35', 'updated_at' => '2026-07-03 08:55:35', 'deleted_at' => null],
            ['id' => 222, 'employee_id' => 8, 'date' => '2026-07-03', 'tasks_completed' => '1	CITY NUTS	FLYER
2	HAMDA	Customize Products
3	NOOR	Customize Products
4	MOSTECH	HIRING PERFORMANCE MARKETER
5	MOSTECH	HIRING SENIOR GRAPHIC DESDIGNER', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:06:42', 'updated_at' => '2026-07-03 18:06:42', 'deleted_at' => null],
            ['id' => 223, 'employee_id' => 3, 'date' => '2026-07-03', 'tasks_completed' => '1. Created 12 backlinks for the Fath Creative website.
2. Conducted a website audit using Ubersuggest. The on-page SEO score reached 100.
3. Generated FAQ Schema for 8 service pages on the Fath Creative website.
4. Implemented the FAQ Schema and requested reindexing through GSC
5. Created 5 backlinks for the TheSayPharma website.
6. Metro new service page FAQ schema created for 4 pages.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:08:05', 'updated_at' => '2026-07-03 18:08:05', 'deleted_at' => null],
            ['id' => 224, 'employee_id' => 10, 'date' => '2026-07-03', 'tasks_completed' => '# Mostech
- Added a pdf generation for daily reports in time tracker to get data

# Probim
- Fetch and display attendance stats to cards in attendance
- Restyle dashboard
- Fixed work from home approve error
- Restyle attendance page
- Fixed attendance data not fetching correctly', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:10:33', 'updated_at' => '2026-07-03 18:10:33', 'deleted_at' => null],
            ['id' => 225, 'employee_id' => 9, 'date' => '2026-07-03', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts & City lassi 
-Mostech posting -Insta & linkdin 
-City lassi -Video posting 
-Create contents
-Manage desighners 
-Update tracking sheet', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:11:31', 'updated_at' => '2026-07-03 18:11:31', 'deleted_at' => null],
            ['id' => 226, 'employee_id' => 6, 'date' => '2026-07-03', 'tasks_completed' => 'CITYNUTS FLYER EDIT
HAMDA KRAFT PRODUCT
HAMDA TISSUE PRODUCT
MOSTCEH WEB DESIGN INTER
MOSTECH DATAENTRY CORDINATOR

HAMDA TISSUE EDIT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:13:52', 'updated_at' => '2026-07-03 18:13:52', 'deleted_at' => null],
            ['id' => 227, 'employee_id' => 21, 'date' => '2026-07-03', 'tasks_completed' => '5 slide post for mostech 
4 posters for noor', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:24:21', 'updated_at' => '2026-07-03 18:24:21', 'deleted_at' => null],
            ['id' => 228, 'employee_id' => 20, 'date' => '2026-07-03', 'tasks_completed' => '--created sop
--created web development project sheet
--attended meetings', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 18:52:33', 'updated_at' => '2026-07-03 18:52:33', 'deleted_at' => null],
            ['id' => 229, 'employee_id' => 5, 'date' => '2026-07-03', 'tasks_completed' => '* Completed the backend development for the Lottery Website.
* Implemented and integrated the required backend functionalities and APIs for the lottery system.
* Designed the UI/UX for the Pixora website, including layout planning and visual design improvements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 19:21:11', 'updated_at' => '2026-07-03 19:21:11', 'deleted_at' => null],
            ['id' => 230, 'employee_id' => 2, 'date' => '2026-07-03', 'tasks_completed' => '1.Done attendance stats api.
2.Done attendance late comers api
3.Done fath schema adding
4.Meeting with WAM', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 19:50:44', 'updated_at' => '2026-07-03 19:50:44', 'deleted_at' => null],
            ['id' => 231, 'employee_id' => 4, 'date' => '2026-07-03', 'tasks_completed' => '1.ProBiz Website – React Animations Updation: Updating  React animations based on client requirement

2.WAM Website – design chnge based on the client requirements 

3.Metro Star Care – Schema Adding

4.Attended client meeting with Wam', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 22:20:54', 'updated_at' => '2026-07-03 22:20:54', 'deleted_at' => null],
            ['id' => 232, 'employee_id' => 7, 'date' => '2026-07-03', 'tasks_completed' => 'Corrections', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-03 23:18:39', 'updated_at' => '2026-07-03 23:18:39', 'deleted_at' => null],
            ['id' => 233, 'employee_id' => 5, 'date' => '2026-07-04', 'tasks_completed' => 'Mostech connect', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:03:25', 'updated_at' => '2026-07-04 13:03:25', 'deleted_at' => null],
            ['id' => 234, 'employee_id' => 21, 'date' => '2026-07-04', 'tasks_completed' => 'Meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:11:19', 'updated_at' => '2026-07-04 13:11:19', 'deleted_at' => null],
            ['id' => 235, 'employee_id' => 3, 'date' => '2026-07-04', 'tasks_completed' => 'Mostech event', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:11:35', 'updated_at' => '2026-07-04 13:11:35', 'deleted_at' => null],
            ['id' => 236, 'employee_id' => 6, 'date' => '2026-07-04', 'tasks_completed' => 'STARACRE DENTAL BEFORE AND AFTER', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:11:53', 'updated_at' => '2026-07-04 13:11:53', 'deleted_at' => null],
            ['id' => 237, 'employee_id' => 10, 'date' => '2026-07-04', 'tasks_completed' => 'Attended MOS Connect', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:12:29', 'updated_at' => '2026-07-04 13:12:29', 'deleted_at' => null],
            ['id' => 238, 'employee_id' => 4, 'date' => '2026-07-04', 'tasks_completed' => '1.probiz updation
2.meeting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:12:42', 'updated_at' => '2026-07-04 13:12:42', 'deleted_at' => null],
            ['id' => 239, 'employee_id' => 8, 'date' => '2026-07-04', 'tasks_completed' => '1	HAMDA	Customize Products (EDIT)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:14:53', 'updated_at' => '2026-07-04 13:14:53', 'deleted_at' => null],
            ['id' => 240, 'employee_id' => 9, 'date' => '2026-07-04', 'tasks_completed' => '-Event 
-Share poster + link in Status & Discussion group-City nuts 
-Mostech Mosbiz posting', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:17:41', 'updated_at' => '2026-07-04 13:17:41', 'deleted_at' => null],
            ['id' => 241, 'employee_id' => 20, 'date' => '2026-07-04', 'tasks_completed' => 'Mostech connect', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 13:29:13', 'updated_at' => '2026-07-04 13:29:13', 'deleted_at' => null],
            ['id' => 242, 'employee_id' => 2, 'date' => '2026-07-04', 'tasks_completed' => '1.Pixora website made live.
2.Send WAM logo as pdf
3.Attended mostech connect', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 15:13:35', 'updated_at' => '2026-07-04 15:13:35', 'deleted_at' => null],
            ['id' => 243, 'employee_id' => 7, 'date' => '2026-07-04', 'tasks_completed' => 'Correction', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-04 22:30:55', 'updated_at' => '2026-07-04 22:30:55', 'deleted_at' => null],
            ['id' => 244, 'employee_id' => 10, 'date' => '2026-07-06', 'tasks_completed' => '# Mostech
- Added company type and country dropdown in addition and updation of company
- Created a country configuration file to differentiate the form fields based on country
- Updated Add employee to show / hide fields according to the country that selected company belongs to
- Created modals for privacy policies and terms and conditions
- Added a checkbox in login page to agree for term and policies

# Probim
- Tested leave management and noted the errors
- Edit payroll was missing some recent changes in add payroll, added that
- Fixed the client error of attendance records not displaying 
- Fixed employee filter in attendance list modal', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:02:17', 'updated_at' => '2026-07-06 18:02:17', 'deleted_at' => null],
            ['id' => 245, 'employee_id' => 4, 'date' => '2026-07-06', 'tasks_completed' => '1.probiz website updations
2. Wam desgin changing', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:06:58', 'updated_at' => '2026-07-06 18:06:58', 'deleted_at' => null],
            ['id' => 246, 'employee_id' => 5, 'date' => '2026-07-06', 'tasks_completed' => 'Updated the content and improved the design of the Pixora website.
Resolved various bugs and fixed responsive layout issues across the website.
Updated the content on the Lottery website.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:09:43', 'updated_at' => '2026-07-06 18:09:43', 'deleted_at' => null],
            ['id' => 247, 'employee_id' => 8, 'date' => '2026-07-06', 'tasks_completed' => '1	MOSTECH	FB BANNER
2	NOOR	FAST FOOD PRODUCTS
3	NOOR	Customize Products (EDIT)
4	NOOR	TISSUE
5	NOOR	KRAFT PAPER PRODUCTS
6	HAMDA	Customize Products (EDIT)
7	CITY NUTS	MP POSTER (5)', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:12:32', 'updated_at' => '2026-07-06 18:12:32', 'deleted_at' => null],
            ['id' => 248, 'employee_id' => 6, 'date' => '2026-07-06', 'tasks_completed' => 'CITY NUTS 9 IMAGE
CITYNUTS CHOCOLATES DAY

CITYLASSI MENU EDIT
MARSOOK PROFILE EDIT
WAM LOGO EDIT
CITYNUTS WEEKEND EDIT', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:14:42', 'updated_at' => '2026-07-06 18:14:42', 'deleted_at' => null],
            ['id' => 249, 'employee_id' => 9, 'date' => '2026-07-06', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City Nuts & City lassi 
-Mostech posting 
-Mozbiz posting 
-Hamda -Poster & Video posting 
-Share Approved posters in the Approved group & Update Tracking sheet
-Manage Desighners
-', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:44:45', 'updated_at' => '2026-07-06 18:44:45', 'deleted_at' => null],
            ['id' => 250, 'employee_id' => 21, 'date' => '2026-07-06', 'tasks_completed' => 'noor poster
hamda poster 
starcare poster 
city lassi poster 
5 image generation', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:53:20', 'updated_at' => '2026-07-06 18:53:20', 'deleted_at' => null],
            ['id' => 251, 'employee_id' => 20, 'date' => '2026-07-06', 'tasks_completed' => '—contacted performance marketer, graphical designer,web development intern candidates to get their details
—scheduled interviews for the shortlisted candidates', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 18:59:46', 'updated_at' => '2026-07-06 18:59:46', 'deleted_at' => null],
            ['id' => 252, 'employee_id' => 7, 'date' => '2026-07-06', 'tasks_completed' => 'One video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-06 23:38:32', 'updated_at' => '2026-07-06 23:38:32', 'deleted_at' => null],
            ['id' => 253, 'employee_id' => 8, 'date' => '2026-07-07', 'tasks_completed' => '1	CITY NUTS	MP POSTER (2 EDIT)
2	NOOR	Customize Products (EDIT)
3	HAMDA	Customize Products (EDIT)
4	CITY NUTS	1248 x 468 (2 OPTION) 
5	CITY NUTS	1600 x 360
6	CITY NUTS	2184 x 520
7	CITY NUTS	936 x 520
8	CITY NUTS	208 x 468
9	CITY NUTS	1248 x 468 MP
10	CITY NUTS	1600 x 360 MP
11	CITY NUTS	2184 x 520 MP
12	CITY NUTS	936 x 520 MP
13	CITY NUTS	208 x 468 MP
14	STARCARE	LASER TREATMENTS A5 (EDIT)
15	HAMDA	THERMAL ROLL', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:00:53', 'updated_at' => '2026-07-07 18:00:53', 'deleted_at' => null],
            ['id' => 254, 'employee_id' => 10, 'date' => '2026-07-07', 'tasks_completed' => '# Probim
- Fixed edit payroll errors while prefilling

# Metrostarcare
- Fixed alignment in homepage
- Restyled font-size which made words to take up more space than expected
- Replaced some of the stock images
- Resized some images sizes to match the alignment of text
- Added linkedin icon in all pages
- Created a secondary homepage with banner replaced with video background', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:05:37', 'updated_at' => '2026-07-07 18:05:37', 'deleted_at' => null],
            ['id' => 255, 'employee_id' => 6, 'date' => '2026-07-07', 'tasks_completed' => 'STARCARE BEARD LASTER 
STARCARE  PREDICTION POST
STARCARE PREDICTION POST
HAMDA 3 PORTION BLACKBASE CONTAINER

CITYNUTS CHOCOLATE DAY EDIT
STARCARE POSTER TV SIZE
HAMDA REDESIGN 3 PORTION BLACKBASE', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:07:27', 'updated_at' => '2026-07-07 18:07:27', 'deleted_at' => null],
            ['id' => 256, 'employee_id' => 21, 'date' => '2026-07-07', 'tasks_completed' => 'starcare edit
noor edit 
noor poster
city lassi poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:12:13', 'updated_at' => '2026-07-07 18:12:13', 'deleted_at' => null],
            ['id' => 257, 'employee_id' => 5, 'date' => '2026-07-07', 'tasks_completed' => '* Solved the caching issue on the Pixora website.
* Tested the SSV website and resolved identified issues.
* Updated the Atrio website\'s meta content and meta description for improved SEO and search engine visibility.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:13:28', 'updated_at' => '2026-07-07 18:13:28', 'deleted_at' => null],
            ['id' => 258, 'employee_id' => 3, 'date' => '2026-07-07', 'tasks_completed' => '1. Completed the Ubersuggest SEO audit for the Thesay Pharma website.
2. Fixed the on-page SEO issues on the Thesay Pharma website.
3. Created homepage content for the Thesay Pharma website.
4. Edited content for the Fath Creative website.
5. Discussed website improvement Fath Creative with Shamila.
6. Researched and listed 20 high DA (Domain Authority 50+) websites for Fath Creative backlink creation.
7. fath creative upcoming exhibition details checked', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:18:20', 'updated_at' => '2026-07-07 18:18:20', 'deleted_at' => null],
            ['id' => 259, 'employee_id' => 4, 'date' => '2026-07-07', 'tasks_completed' => 'ProBiz Website Live Updates – Completed live website updates, fixed reported issues, and implemented client-requested changes to ensure the website functions smoothly.
WAM Website Design Changes – Continued the final-stage design updates.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:24:23', 'updated_at' => '2026-07-07 18:24:23', 'deleted_at' => null],
            ['id' => 260, 'employee_id' => 20, 'date' => '2026-07-07', 'tasks_completed' => '— scheduled web interviews
— updated web development projects
— sort employees attendence from jan', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:25:11', 'updated_at' => '2026-07-07 18:25:11', 'deleted_at' => null],
            ['id' => 261, 'employee_id' => 9, 'date' => '2026-07-07', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts 
-Share Approved posters in the Approved group 
-Update Tracking sheet
-Noor posting 
-Mosbiz posting 
-Manage desighners 
-Shared posters to client', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 18:38:36', 'updated_at' => '2026-07-07 18:38:36', 'deleted_at' => null],
            ['id' => 262, 'employee_id' => 2, 'date' => '2026-07-07', 'tasks_completed' => '1.Made the Atrio website live.
2.Made the Probiz website live.
3.Updated the Add Company and Edit Company APIs.
4.Communicated with the SSV Lottery client regarding project requirements.
5.Created an email account for Powertronics.
6.Updated the Pixora website files.
7.Conducted a meeting with Shamila to discuss the project status.
8.Assigned Metro Starcare updates to Fidha.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-07 19:49:09', 'updated_at' => '2026-07-07 19:49:09', 'deleted_at' => null],
            ['id' => 263, 'employee_id' => 8, 'date' => '2026-07-08', 'tasks_completed' => '1	HAMDA	THERMAL ROLL (EDIT)
2	CITY NUTS	WEEKEND POSTER - WALNUTS
3	CITY LESSI	Oreo Milkshake
4	STARCARE	LASER TREATMENTS (edit)
5	NOOR	THERMAL ROLL', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:10:33', 'updated_at' => '2026-07-08 18:10:33', 'deleted_at' => null],
            ['id' => 264, 'employee_id' => 3, 'date' => '2026-07-08', 'tasks_completed' => '1. Fath Creative: 3 upcoming exhibition project pages content creation
2. Created 10 high DA (50+) backlinks.
3. Listed 15 high DA (50+) backlink sites.
4. Added additional keywords in SEMrush for Fath Creative.
5. Checked TheSay Pharma technical SEO.
6. Checked TheSay Pharma performance data for the last 28 days.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:11:19', 'updated_at' => '2026-07-08 18:11:19', 'deleted_at' => null],
            ['id' => 265, 'employee_id' => 10, 'date' => '2026-07-08', 'tasks_completed' => '# thesay pharma
- Created all pages and styled home, about, services, segments, partners and teams
- Added same animations, structure and styles
- Pushed latest code to GitHub and hosted on vercel
- Pages pending - contact, bog and blog details, careers, and download option', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:18:54', 'updated_at' => '2026-07-08 18:18:54', 'deleted_at' => null],
            ['id' => 266, 'employee_id' => 6, 'date' => '2026-07-08', 'tasks_completed' => 'STARCARE FIFA PEDICTION
STARCARE FIFA PREDICTION
STARCARE FIFA FINAL PREDICTION
CITYNUTSWEEKEND
STARCARE HYDRA FACIAL', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:22:01', 'updated_at' => '2026-07-08 18:22:01', 'deleted_at' => null],
            ['id' => 267, 'employee_id' => 20, 'date' => '2026-07-08', 'tasks_completed' => '— attended pixon client meeting
—call web intern to get details and share the details in group
—hunt for performance marketer
And share it in team group', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:33:20', 'updated_at' => '2026-07-08 18:33:20', 'deleted_at' => null],
            ['id' => 268, 'employee_id' => 5, 'date' => '2026-07-08', 'tasks_completed' => '* Completed the UI design for the EntireHospitality website.
* Worked on design updates and improvements for the Pixon website.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:36:41', 'updated_at' => '2026-07-08 18:36:41', 'deleted_at' => null],
            ['id' => 269, 'employee_id' => 9, 'date' => '2026-07-08', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City nuts & City lassi 
-Hamda posting 
-Share Approved posters in the Approved group
-Update tracking sheet 
-Manage Designers', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:46:32', 'updated_at' => '2026-07-08 18:46:32', 'deleted_at' => null],
            ['id' => 270, 'employee_id' => 4, 'date' => '2026-07-08', 'tasks_completed' => 'WAM Website Design Updates

Continued design enhancements for the WAM website based on client feedback.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 18:49:54', 'updated_at' => '2026-07-08 18:49:54', 'deleted_at' => null],
            ['id' => 271, 'employee_id' => 21, 'date' => '2026-07-08', 'tasks_completed' => 'City nuts flyers', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 19:12:47', 'updated_at' => '2026-07-08 19:12:47', 'deleted_at' => null],
            ['id' => 272, 'employee_id' => 2, 'date' => '2026-07-08', 'tasks_completed' => '1. Updated the Probim API to send the updated company email address to employees whenever the company email is changed.
2. Developed an API to send notifications for document expiry.
3. Developed an API to notify the HR team about upcoming document expirations.
4. Attended the Pixon client meeting, gathered the requirements, and shared them with Jeevan.
5. Tested the WAM website and provided suggestions for improvements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 19:19:03', 'updated_at' => '2026-07-08 19:19:03', 'deleted_at' => null],
            ['id' => 273, 'employee_id' => 7, 'date' => '2026-07-08', 'tasks_completed' => '2 video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-08 23:56:53', 'updated_at' => '2026-07-08 23:56:53', 'deleted_at' => null],
            ['id' => 274, 'employee_id' => 8, 'date' => '2026-07-09', 'tasks_completed' => '1	STARCARE	LASER HAIR REMOVAL 4 (WOMAN)
2	STARCARE	MP4 LASER TREATMENTS
3	CITY NUTS	INSTAGRAM HIGHLIGHTS COVER (6)
4	STARCARE	LASER HAIR REMOVAL 4 (WOMAN) EDIT
5	STARCARE	MP4 LASER HAIR REMOVAL 4 (WOMAN)
6	CITY NUTS	INSTAGRAM HIGHLIGHTS COVER OPTION 2 (6)
7	PIXORA	WE DO COMPANY PROFILE', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:00:46', 'updated_at' => '2026-07-09 18:00:46', 'deleted_at' => null],
            ['id' => 275, 'employee_id' => 6, 'date' => '2026-07-09', 'tasks_completed' => 'STARCARE HAIR REMOVAL
CITYLASSI OFFER
FIFA MATCH - NORWAY ENG

MP4 ENGLAND - NORWAY
MP4 DR MAMMU
MP4 SPAIN - BELGIUM
MP4 FRANCE - MOROCCO
MP4 - BEARD LINE PERFECTION', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:00:59', 'updated_at' => '2026-07-09 18:00:59', 'deleted_at' => null],
            ['id' => 276, 'employee_id' => 3, 'date' => '2026-07-09', 'tasks_completed' => '1. Created 9 backlinks for Fath Creative on DA 50+ websites.
2. Listed 15 high DA (50+) sites for backlinks.
3. Created 11 backlinks for THESAY Pharma on DA 50+ websites.
4. Listed 15 high DA (50+) sites for backlinks.
5. Created an infographic for THESAY Pharma.
6. Checked and compared the last 28 days\' data for Fath Creative in GSC and GA4.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:05:44', 'updated_at' => '2026-07-09 18:05:44', 'deleted_at' => null],
            ['id' => 277, 'employee_id' => 20, 'date' => '2026-07-09', 'tasks_completed' => '--contacted performance marketer to get their details
--scheduled interviews with shanoob and nihad
--contacted Dotin academies to get candidate
--contacted cda to get candidate information', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:34:22', 'updated_at' => '2026-07-09 18:34:22', 'deleted_at' => null],
            ['id' => 278, 'employee_id' => 9, 'date' => '2026-07-09', 'tasks_completed' => '-Share poster + link in Status & Discussion group -City Nuts 
-Share Approved posters in the Approved group & Update tracking sheet 
-Hamda , Noor , Mozbiz posting 
-Manage designers 
-Share posters to Client', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:42:19', 'updated_at' => '2026-07-09 18:42:19', 'deleted_at' => null],
            ['id' => 279, 'employee_id' => 10, 'date' => '2026-07-09', 'tasks_completed' => '# Thesay Pharma
- Created remaining pages and styled them
- Made pages responsive

# Others
- Solved immediate bug for probim from client to fix filter and export in attendance report
- Helped in migrating lottery site database to company mongodb atlas account
- Helped in starting a web service for lottery in render', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:58:57', 'updated_at' => '2026-07-09 18:58:57', 'deleted_at' => null],
            ['id' => 280, 'employee_id' => 4, 'date' => '2026-07-09', 'tasks_completed' => '1. Completed all WAM website updates based on client suggestions and resolved the reported issues.

2. Worked on the Probim HRMS Document module by creating the document page and adding the required fields.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:59:13', 'updated_at' => '2026-07-09 18:59:13', 'deleted_at' => null],
            ['id' => 281, 'employee_id' => 21, 'date' => '2026-07-09', 'tasks_completed' => 'Hamda image generation 
Citynuts weekend poster', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:59:34', 'updated_at' => '2026-07-09 18:59:34', 'deleted_at' => null],
            ['id' => 282, 'employee_id' => 5, 'date' => '2026-07-09', 'tasks_completed' => 'Daily Work Report

Date: 09 July 2026


* Updated the Pixon website.
* Made design, content, and UI improvements across the website.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 19:03:28', 'updated_at' => '2026-07-09 19:03:28', 'deleted_at' => null],
            ['id' => 283, 'employee_id' => 7, 'date' => '2026-07-09', 'tasks_completed' => '1 Video editing', 'plan_tomorrow' => 'Video editing', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 21:47:16', 'updated_at' => '2026-07-09 21:47:16', 'deleted_at' => null],
            ['id' => 284, 'employee_id' => 2, 'date' => '2026-07-09', 'tasks_completed' => '1. Updated the UI changes for the Atrio website.
2. Purchased the SSV Lottery domain under the Mostech account.
3. Deployed the SSV Lottery application on Hostinger, Render, and MongoDB Atlas.
4. Investigated and verified the email-related issue for PTS.
5. Completed the document expiry notification feature in Probim.
6. Fixed the attendance report issue in Probim.
7. Tested the WAM website and shared suggestions with Albin.
8. Coordinated with clients regarding ongoing project updates and requirements.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 22:02:22', 'updated_at' => '2026-07-09 22:02:22', 'deleted_at' => null],
            ['id' => 285, 'employee_id' => 4, 'date' => '2026-07-10', 'tasks_completed' => 'ddddff', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-13 12:55:55', 'updated_at' => '2026-07-13 12:55:55', 'deleted_at' => null],
            ['id' => 286, 'employee_id' => 2, 'date' => '2026-07-10', 'tasks_completed' => 'test tasks', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-13 14:51:38', 'updated_at' => '2026-07-13 14:51:38', 'deleted_at' => null],
            ['id' => 287, 'employee_id' => 4, 'date' => '2026-07-13', 'tasks_completed' => 'hfdhfd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-20 11:07:04', 'updated_at' => '2026-07-20 11:07:04', 'deleted_at' => null],
            ['id' => 288, 'employee_id' => 2, 'date' => '2026-07-13', 'tasks_completed' => 'Completed all tasks', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-20 11:40:47', 'updated_at' => '2026-07-20 11:40:47', 'deleted_at' => null],
            ['id' => 289, 'employee_id' => 23, 'date' => '2026-07-22', 'tasks_completed' => 'uuuuuuuuuu', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-22 16:57:03', 'updated_at' => '2026-07-22 16:57:03', 'deleted_at' => null],
            ['id' => 299, 'employee_id' => 28, 'date' => '2026-07-23', 'tasks_completed' => 'dsssssssssssssssssssssssssssssssss', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-23 11:56:04', 'updated_at' => '2026-07-23 11:56:04', 'deleted_at' => null],
            ['id' => 300, 'employee_id' => 2, 'date' => '2026-07-20', 'tasks_completed' => 'dddfffd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-27 15:23:01', 'updated_at' => '2026-07-27 15:23:01', 'deleted_at' => null],
            ['id' => 301, 'employee_id' => 31, 'date' => '2026-08-18', 'tasks_completed' => 'ffff', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-08-18 12:02:27', 'updated_at' => '2026-08-28 15:06:31', 'deleted_at' => null],
            ['id' => 302, 'employee_id' => 3, 'date' => '2026-07-10', 'tasks_completed' => 'fergf', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-08-18 14:56:52', 'updated_at' => '2026-08-18 14:56:52', 'deleted_at' => null],
            ['id' => 303, 'employee_id' => 3, 'date' => '2026-08-18', 'tasks_completed' => 'yufhfgdg', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-08-18 15:10:55', 'updated_at' => '2026-08-18 15:10:55', 'deleted_at' => null],
            ['id' => 304, 'employee_id' => 31, 'date' => '2026-08-28', 'tasks_completed' => 'ddd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-08-28 15:32:57', 'updated_at' => '2026-08-29 11:36:53', 'deleted_at' => null],
            ['id' => 305, 'employee_id' => 31, 'date' => '2026-08-29', 'tasks_completed' => 'llllllll', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-01 10:26:13', 'updated_at' => '2026-09-01 10:26:13', 'deleted_at' => null],
            ['id' => 306, 'employee_id' => 31, 'date' => '2026-09-01', 'tasks_completed' => 'dddd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-01 11:49:19', 'updated_at' => '2026-09-01 12:21:47', 'deleted_at' => null],
            ['id' => 307, 'employee_id' => 3, 'date' => '2026-09-07', 'tasks_completed' => 'mmmmmmmmmmm', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-08 09:07:46', 'updated_at' => '2026-09-08 09:07:46', 'deleted_at' => null],
            ['id' => 308, 'employee_id' => 3, 'date' => '2026-09-08', 'tasks_completed' => 'done everything', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 10:51:00', 'updated_at' => '2026-09-09 14:52:11', 'deleted_at' => null],
            ['id' => 309, 'employee_id' => 30, 'date' => '2026-09-09', 'tasks_completed' => 'dddssss', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 11:02:02', 'updated_at' => '2026-09-09 11:36:36', 'deleted_at' => null],
            ['id' => 310, 'employee_id' => 31, 'date' => '2026-09-02', 'tasks_completed' => 'jjjjjjjjjjjjjjjjjj', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 11:38:05', 'updated_at' => '2026-09-09 11:38:05', 'deleted_at' => null],
            ['id' => 311, 'employee_id' => 30, 'date' => '2026-09-08', 'tasks_completed' => 'llllllllllllllll', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 11:44:54', 'updated_at' => '2026-09-09 11:44:54', 'deleted_at' => null],
            ['id' => 312, 'employee_id' => 1, 'date' => '2026-09-08', 'tasks_completed' => 'Completed', 'plan_tomorrow' => 'Nothing', 'pending_tasks' => null, 'remarks' => 'none', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 11:50:31', 'updated_at' => '2026-09-09 11:51:24', 'deleted_at' => null],
            ['id' => 313, 'employee_id' => 30, 'date' => '2026-09-06', 'tasks_completed' => 'ju777ijmmmmmmmmmmm', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 12:11:35', 'updated_at' => '2026-09-09 12:14:51', 'deleted_at' => null],
            ['id' => 314, 'employee_id' => 30, 'date' => '2026-09-05', 'tasks_completed' => 'bbnjjmmm', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 12:15:59', 'updated_at' => '2026-09-09 12:15:59', 'deleted_at' => null],
            ['id' => 315, 'employee_id' => 4, 'date' => '2026-09-08', 'tasks_completed' => 'Completed everything mentioned.', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 14:48:18', 'updated_at' => '2026-09-09 14:48:18', 'deleted_at' => null],
            ['id' => 316, 'employee_id' => 3, 'date' => '2026-09-01', 'tasks_completed' => '--------Completed--------', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 14:49:08', 'updated_at' => '2026-09-09 14:49:08', 'deleted_at' => null],
            ['id' => 317, 'employee_id' => 31, 'date' => '2026-09-09', 'tasks_completed' => 'rfgrgrdgd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-09 14:52:37', 'updated_at' => '2026-09-09 14:52:37', 'deleted_at' => null],
            ['id' => 318, 'employee_id' => 36, 'date' => '2026-09-11', 'tasks_completed' => 'hh', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-11 15:30:08', 'updated_at' => '2026-09-11 15:30:08', 'deleted_at' => null],
            ['id' => 319, 'employee_id' => 31, 'date' => '2026-09-17', 'tasks_completed' => 'yyyyyyyyyyyyy', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-22 09:45:07', 'updated_at' => '2026-09-22 09:45:07', 'deleted_at' => null],
            ['id' => 320, 'employee_id' => 37, 'date' => '2026-09-11', 'tasks_completed' => 'Ghg', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-23 16:51:27', 'updated_at' => '2026-09-23 16:51:27', 'deleted_at' => null],
            ['id' => 321, 'employee_id' => 31, 'date' => '2026-09-22', 'tasks_completed' => 'ddddddddddddd', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-24 10:05:36', 'updated_at' => '2026-09-24 10:05:36', 'deleted_at' => null],
            ['id' => 322, 'employee_id' => 31, 'date' => '2026-09-24', 'tasks_completed' => 'jkjikl', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-25 10:42:12', 'updated_at' => '2026-09-25 10:42:12', 'deleted_at' => null],
            ['id' => 323, 'employee_id' => 37, 'date' => '2026-09-23', 'tasks_completed' => 'hhhhhhhhhhh', 'plan_tomorrow' => 'ff', 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-26 09:58:38', 'updated_at' => '2026-09-26 09:58:38', 'deleted_at' => null],
            ['id' => 324, 'employee_id' => 31, 'date' => '2026-09-25', 'tasks_completed' => 'dsvsdvsvsdsvddsdsvdsv', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-20 09:23:46', 'updated_at' => '2026-10-20 09:23:46', 'deleted_at' => null],
            ['id' => 325, 'employee_id' => 2, 'date' => '2026-07-27', 'tasks_completed' => 'vggggggg', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-29 09:29:52', 'updated_at' => '2026-10-29 09:29:52', 'deleted_at' => null],
            ['id' => 326, 'employee_id' => 2, 'date' => '2026-10-29', 'tasks_completed' => 'completed', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-29 09:20:53', 'updated_at' => '2026-10-29 10:48:49', 'deleted_at' => null],
            ['id' => 327, 'employee_id' => 31, 'date' => '2026-10-20', 'tasks_completed' => 'retert', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-10 12:09:49', 'updated_at' => '2026-11-10 12:21:22', 'deleted_at' => null],
            ['id' => 328, 'employee_id' => 31, 'date' => '2026-11-10', 'tasks_completed' => 'ded', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-10 12:25:11', 'updated_at' => '2026-11-10 12:25:11', 'deleted_at' => null],
            ['id' => 329, 'employee_id' => 107, 'date' => '2026-11-24', 'tasks_completed' => 'rrrrrrrrrrr', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-25 03:47:07', 'updated_at' => '2026-11-25 03:47:07', 'deleted_at' => null],
            ['id' => 330, 'employee_id' => 110, 'date' => '2026-11-25', 'tasks_completed' => 'testing testing', 'plan_tomorrow' => null, 'pending_tasks' => null, 'remarks' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-26 04:38:06', 'updated_at' => '2026-11-26 04:38:06', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('task_reports')->insert($chunk);
        }
    }
}
