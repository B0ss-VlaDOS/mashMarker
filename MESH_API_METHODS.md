# Все найденные методы API МЭШ

**3178 определений методов, 47 API-клиентов.** Извлечены из двух JavaScript-сборок учительского приложения; совпадающие определения объединены. Дата: 12.11.2026.

Это каталог объявленных методов, а не список успешно проверенных запросов. `{p1}`, `{p2}` — позиционные параметры пути из сжатого JavaScript. Схемы тел запросов здесь не приводятся. Служебное API PHP-помощника не включено.

Хост: `https://school.mos.ru`. Для каждого клиента указаны известные базовые пути из конфигураций. Если путь не найден, оставлен его ключ `apiPathKey` — адрес не придуман.

## Содержание

- [CoreSpoApi](#corespoapi) — 511
- [PlanSpoApi](#planspoapi) — 237
- [ReportSpoApi](#reportspoapi) — 185
- [AttestationSpoApi](#attestationspoapi) — 7
- [AttestationV2SpoApi](#attestationv2spoapi) — 22
- [AeSpoApi](#aespoapi) — 158
- [EcSpoApi](#ecspoapi) — 110
- [OrganizerSpoApi](#organizerspoapi) — 18
- [CoreApi](#coreapi) — 514
- [PlanApi](#planapi) — 211
- [ReportApi](#reportapi) — 188
- [ACLApi](#aclapi) — 7
- [AEApi](#aeapi) — 173
- [AeReportApi](#aereportapi) — 6
- [AttachmentsApi](#attachmentsapi) — 17
- [AupdApi](#aupdapi) — 100
- [AutoScheduleApi](#autoscheduleapi) — 15
- [AutoScheduleSpoApi](#autoschedulespoapi) — 18
- [ChatSferumApi](#chatsferumapi) — 17
- [ClassmateApi](#classmateapi) — 30
- [ConsentsApi](#consentsapi) — 6
- [DraftsApi](#draftsapi) — 3
- [ECApi](#ecapi) — 119
- [EcReportApi](#ecreportapi) — 5
- [EventCalendarApi](#eventcalendarapi) — 9
- [ExamApi](#examapi) — 100
- [LibCmsApi](#libcmsapi) — 130
- [LogApi](#logapi) — 4
- [LRSApi](#lrsapi) — 3
- [LRSV2Api](#lrsv2api) — 2
- [MaterialsV1Api](#materialsv1api) — 3
- [MaterialsV2Api](#materialsv2api) — 2
- [MaterialsV3Api](#materialsv3api) — 2
- [NsiDictionariesApi](#nsidictionariesapi) — 1
- [NsiThemeFrameApi](#nsithemeframeapi) — 26
- [OrganizerApi](#organizerapi) — 22
- [PartnerApi](#partnerapi) — 45
- [ProjectsCoreApi](#projectscoreapi) — 12
- [ProjectsNotificationApi](#projectsnotificationapi) — 1
- [ProjectsReceiverApi](#projectsreceiverapi) — 2
- [PsychologyApi](#psychologyapi) — 60
- [S3proxyApi](#s3proxyapi) — 3
- [SocialApi](#socialapi) — 32
- [SocialClassmateApi](#socialclassmateapi) — 16
- [SocialPsychologyApi](#socialpsychologyapi) — 13
- [SoftSkillsApi](#softskillsapi) — 10
- [UserSettingsApi](#usersettingsapi) — 3
- [Дополнительные методы дневника](#дополнительные-методы-дневника)

## CoreSpoApi

База `corePath` (СПО): `/api/profeducation/core/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/academic_debt_attempt` | `postAcademicDebtAttempt` |
| `PUT` | `/academic_debt_attempt/academic_debt_final_marks/{p1}` | `putAcademicDebtAttemptAcademicDebtFinalMarksByAcademicDebtFinalMarksId` |
| `DELETE` | `/academic_debt_attempt/academic_debt_final_marks/{p1}` | `deleteAcademicDebtAttemptAcademicDebtFinalMarksByAcademicDebtFinalMarksId` |
| `POST` | `/academic_debt_documents` | `postAcademicDebtDocuments` |
| `GET` | `/academic_debt_documents/{p1}` | `getAcademicDebtDocumentsByAcademicDebtDocumentId` |
| `GET` | `/academic_debts` | `getAcademicDebts` |
| `GET` | `/academic_years` | `getAcademicYears` |
| `GET` | `/academic_years/check_date` | `getAcademicYearsCheckDate` |
| `GET` | `/academic_years/{p1}` | `getAcademicYearsByAcademicYearId` |
| `GET` | `/achievements` | `getAchievements` |
| `POST` | `/achievements` | `postAchievements` |
| `GET` | `/achievements/{p1}` | `getAchievementsByAchievementId` |
| `PUT` | `/achievements/{p1}` | `putAchievementsByAchievementId` |
| `DELETE` | `/achievements/{p1}` | `deleteAchievementsByAchievementId` |
| `GET` | `/actuator` | `getActuator` |
| `GET` | `/actuator/health` | `getActuatorHealth` |
| `GET` | `/actuator/health/**` | `getActuatorHealthStar` |
| `GET` | `/actuator/info` | `getActuatorInfo` |
| `GET` | `/actuator/prometheus` | `getActuatorPrometheus` |
| `GET` | `/approved_controllable_items` | `getApprovedControllableItems` |
| `POST` | `/approved_controllable_items` | `postApprovedControllableItems` |
| `GET` | `/approved_controllable_items/{p1}` | `getApprovedControllableItemsByApprovedControllableItemId` |
| `DELETE` | `/approved_controllable_items/{p1}` | `deleteApprovedControllableItemsByApprovedControllableItemId` |
| `GET` | `/attachments` | `getAttachments` |
| `POST` | `/attachments` | `postAttachments` |
| `DELETE` | `/attachments/{p1}` | `deleteAttachmentsByAttachmentId` |
| `GET` | `/attendance_days_meta_data` | `getAttendanceDaysMetaData` |
| `GET` | `/attendance_notifications` | `getAttendanceNotifications` |
| `POST` | `/attendance_notifications` | `postAttendanceNotifications` |
| `PUT` | `/attendance_notifications` | `putAttendanceNotifications` |
| `GET` | `/attendance_notifications/{p1}` | `getAttendanceNotificationsByAttendanceNotificationId` |
| `DELETE` | `/attendance_notifications/{p1}` | `deleteAttendanceNotificationsByAttendanceNotificationId` |
| `GET` | `/attendances` | `getAttendances` |
| `POST` | `/attendances` | `postAttendances` |
| `GET` | `/attendances/first_lesson/{p1}` | `getAttendancesFirstLessonByOrganizationId` |
| `GET` | `/attendances/{p1}` | `getAttendancesByAttendanceId` |
| `PUT` | `/attendances/{p1}` | `putAttendancesByAttendanceId` |
| `DELETE` | `/attendances/{p1}` | `deleteAttendancesByAttendanceId` |
| `GET` | `/attendances_students` | `getAttendancesStudents` |
| `GET` | `/attestation_duplicate` | `getAttestationDuplicate` |
| `POST` | `/attestation_duplicate` | `postAttestationDuplicate` |
| `GET` | `/attestation_duplicate/{p1}` | `getAttestationDuplicateByAttestationDuplicateId` |
| `PUT` | `/attestation_duplicate/{p1}` | `putAttestationDuplicateByAttestationDuplicateId` |
| `DELETE` | `/attestation_duplicate/{p1}` | `deleteAttestationDuplicateByAttestationDuplicateId` |
| `GET` | `/attestation_duplicate_reasons` | `getAttestationDuplicateReasons` |
| `GET` | `/attestation_duplicate_reasons/{p1}` | `getAttestationDuplicateReasonsByAttestationDuplicateReasonId` |
| `GET` | `/attestation_form` | `getAttestationForm` |
| `GET` | `/attestation_numbers` | `getAttestationNumbers` |
| `POST` | `/attestation_numbers/massfilling/{p1}` | `postAttestationNumbersMassfillingByKey` |
| `GET` | `/attestation_numbers/{p1}` | `getAttestationNumbersByAttestationNumberId` |
| `PUT` | `/attestation_numbers/{p1}` | `putAttestationNumbersByAttestationNumberId` |
| `PATCH` | `/attestation_numbers/{p1}` | `patchAttestationNumbersByAttestationNumberId` |
| `GET` | `/attestation_periods` | `getAttestationPeriods` |
| `POST` | `/attestation_periods` | `postAttestationPeriods` |
| `GET` | `/attestation_periods/{p1}` | `getAttestationPeriodsByAttestationPeriodId` |
| `PUT` | `/attestation_periods/{p1}` | `putAttestationPeriodsByAttestationPeriodId` |
| `DELETE` | `/attestation_periods/{p1}` | `deleteAttestationPeriodsByAttestationPeriodId` |
| `GET` | `/attestation_periods_schedules` | `getAttestationPeriodsSchedules` |
| `POST` | `/attestation_periods_schedules` | `postAttestationPeriodsSchedules` |
| `GET` | `/attestation_periods_schedules/{p1}` | `getAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `PUT` | `/attestation_periods_schedules/{p1}` | `putAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `DELETE` | `/attestation_periods_schedules/{p1}` | `deleteAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `POST` | `/attestation_print` | `postAttestationPrint` |
| `PUT` | `/attestation_print` | `putAttestationPrint` |
| `GET` | `/attestation_subject_lists` | `getAttestationSubjectLists` |
| `POST` | `/attestation_subject_lists` | `postAttestationSubjectLists` |
| `GET` | `/attestation_subject_lists/{p1}` | `getAttestationSubjectListsByAttestationSubjectListId` |
| `POST` | `/attestation_subject_lists/{p1}` | `postAttestationSubjectListsByCount` |
| `PUT` | `/attestation_subject_lists/{p1}` | `putAttestationSubjectListsByAttestationSubjectListId` |
| `DELETE` | `/attestation_subject_lists/{p1}` | `deleteAttestationSubjectListsByAttestationSubjectListId` |
| `POST` | `/attestation_subject_lists/{p1}/copy` | `postAttestationSubjectListsByAttestationSubjectListIdCopy` |
| `GET` | `/attestation_subject_lists_fixed` | `getAttestationSubjectListsFixed` |
| `POST` | `/attestation_subject_lists_fixed` | `postAttestationSubjectListsFixed` |
| `GET` | `/auto_criteria` | `getAutoCriteria` |
| `GET` | `/average_marks` | `getAverageMarks` |
| `GET` | `/average_marks_attestation_period` | `getAverageMarksAttestationPeriod` |
| `GET` | `/average_marks_period` | `getAverageMarksPeriod` |
| `GET` | `/average_marks_year` | `getAverageMarksYear` |
| `GET` | `/aware_journals` | `getAwareJournals` |
| `POST` | `/aware_journals` | `postAwareJournals` |
| `GET` | `/aware_journals/{p1}` | `getAwareJournalsByAwareJournalId` |
| `PUT` | `/aware_journals/{p1}` | `putAwareJournalsByAwareJournalId` |
| `DELETE` | `/aware_journals/{p1}` | `deleteAwareJournalsByAwareJournalId` |
| `GET` | `/banners` | `getBanners` |
| `POST` | `/banners` | `postBanners` |
| `GET` | `/banners/{p1}` | `getBannersByBannerId` |
| `PUT` | `/banners/{p1}` | `putBannersByBannerId` |
| `DELETE` | `/banners/{p1}` | `deleteBannersByBannerId` |
| `GET` | `/bells_timetable_assignments` | `getBellsTimetableAssignments` |
| `POST` | `/bells_timetable_assignments` | `postBellsTimetableAssignments` |
| `GET` | `/bells_timetable_assignments/{p1}` | `getBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `PUT` | `/bells_timetable_assignments/{p1}` | `putBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `DELETE` | `/bells_timetable_assignments/{p1}` | `deleteBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `GET` | `/bells_timetables` | `getBellsTimetables` |
| `POST` | `/bells_timetables` | `postBellsTimetables` |
| `GET` | `/bells_timetables/{p1}` | `getBellsTimetablesByBellsTimetableId` |
| `PUT` | `/bells_timetables/{p1}` | `putBellsTimetablesByBellsTimetableId` |
| `DELETE` | `/bells_timetables/{p1}` | `deleteBellsTimetablesByBellsTimetableId` |
| `GET` | `/buildings` | `getBuildings` |
| `POST` | `/buildings` | `postBuildings` |
| `GET` | `/buildings/areas_districts` | `getBuildingsAreasDistricts` |
| `GET` | `/buildings/building_classes` | `getBuildingsBuildingClasses` |
| `GET` | `/buildings/{p1}` | `getBuildingsByBuildingId` |
| `PUT` | `/buildings/{p1}` | `putBuildingsByBuildingId` |
| `DELETE` | `/buildings/{p1}` | `deleteBuildingsByBuildingId` |
| `GET` | `/calendar_transpositions` | `getCalendarTranspositions` |
| `GET` | `/calendar_transpositions/{p1}` | `getCalendarTranspositionsByCalendarTranspositionId` |
| `GET` | `/calendars/{p1}` | `getCalendarsByCalendarId` |
| `GET` | `/calendars/{p1}/calendar_transpositions` | `getCalendarsByCalendarIdCalendarTranspositions` |
| `GET` | `/captcha` | `getCaptcha` |
| `GET` | `/city_areas` | `getCityAreas` |
| `GET` | `/city_areas/{p1}` | `getCityAreasByCityAreaId` |
| `GET` | `/city_buildings` | `getCityBuildings` |
| `POST` | `/city_buildings` | `postCityBuildings` |
| `GET` | `/city_buildings/{p1}` | `getCityBuildingsByCityBuildingId` |
| `PUT` | `/city_buildings/{p1}` | `putCityBuildingsByCityBuildingId` |
| `DELETE` | `/city_buildings/{p1}` | `deleteCityBuildingsByCityBuildingId` |
| `GET` | `/city_buildings_categories` | `getCityBuildingsCategories` |
| `GET` | `/city_buildings_categories/{p1}` | `getCityBuildingsCategoriesByCityBuildingsCategoryId` |
| `GET` | `/city_districts` | `getCityDistricts` |
| `GET` | `/city_districts/{p1}` | `getCityDistrictsByCityDistrictId` |
| `GET` | `/class_levels` | `getClassLevels` |
| `GET` | `/class_levels/{p1}` | `getClassLevelsByClassLevelId` |
| `GET` | `/class_units` | `getClassUnits` |
| `POST` | `/class_units` | `postClassUnits` |
| `GET` | `/class_units/attestation_fixation` | `getClassUnitsAttestationFixation` |
| `POST` | `/class_units/class_to_building` | `postClassUnitsClassToBuilding` |
| `GET` | `/class_units/requires_decisions` | `getClassUnitsRequiresDecisions` |
| `GET` | `/class_units/selected` | `getClassUnitsSelected` |
| `GET` | `/class_units/{p1}` | `getClassUnitsByClassUnitId` |
| `PUT` | `/class_units/{p1}` | `putClassUnitsByClassUnitId` |
| `DELETE` | `/class_units/{p1}` | `deleteClassUnitsByClassUnitId` |
| `POST` | `/class_units/{p1}/attestation_fixation` | `postClassUnitsByClassUnitIdAttestationFixation` |
| `GET` | `/completion_course` | `getCompletionCourse` |
| `GET` | `/connected_parallel_curriculas` | `getConnectedParallelCurriculas` |
| `POST` | `/connected_parallel_curriculas` | `postConnectedParallelCurriculas` |
| `GET` | `/connected_parallel_curriculas/{p1}` | `getConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `PUT` | `/connected_parallel_curriculas/{p1}` | `putConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `DELETE` | `/connected_parallel_curriculas/{p1}` | `deleteConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `GET` | `/control_forms` | `getControlForms` |
| `POST` | `/control_forms` | `postControlForms` |
| `GET` | `/control_forms/tag/{p1}` | `getControlFormsTagByTag` |
| `GET` | `/control_forms/{p1}` | `getControlFormsByControlFormId` |
| `PUT` | `/control_forms/{p1}` | `putControlFormsByControlFormId` |
| `DELETE` | `/control_forms/{p1}` | `deleteControlFormsByControlFormId` |
| `GET` | `/controllable_items` | `getControllableItems` |
| `POST` | `/controllable_items` | `postControllableItems` |
| `GET` | `/controllable_items/{p1}` | `getControllableItemsByControllableItemId` |
| `PUT` | `/controllable_items/{p1}` | `putControllableItemsByControllableItemId` |
| `DELETE` | `/controllable_items/{p1}` | `deleteControllableItemsByControllableItemId` |
| `GET` | `/counties` | `getCounties` |
| `GET` | `/counties/{p1}` | `getCountiesByCountyName` |
| `GET` | `/credentials_change_requests` | `getCredentialsChangeRequests` |
| `POST` | `/credentials_change_requests` | `postCredentialsChangeRequests` |
| `GET` | `/credentials_change_requests/{p1}` | `getCredentialsChangeRequestsByCredentialsChangeRequestId` |
| `PUT` | `/credentials_change_requests/{p1}` | `putCredentialsChangeRequestsByCredentialsChangeRequestId` |
| `GET` | `/datasource_config` | `getDatasourceConfig` |
| `GET` | `/diplom_gia_attributes` | `getDiplomGiaAttributes` |
| `POST` | `/diplom_gia_attributes` | `postDiplomGiaAttributes` |
| `GET` | `/diplom_gia_attributes/{p1}` | `getDiplomGiaAttributesById` |
| `PUT` | `/diplom_gia_attributes/{p1}` | `putDiplomGiaAttributesById` |
| `DELETE` | `/diplom_gia_attributes/{p1}` | `deleteDiplomGiaAttributesById` |
| `GET` | `/diplom_marks` | `getDiplomMarks` |
| `POST` | `/diplom_marks` | `postDiplomMarks` |
| `GET` | `/diplom_marks/{p1}` | `getDiplomMarksById` |
| `PUT` | `/diplom_marks/{p1}` | `putDiplomMarksById` |
| `DELETE` | `/diplom_marks/{p1}` | `deleteDiplomMarksById` |
| `GET` | `/diplom_practice_attributes` | `getDiplomPracticeAttributes` |
| `POST` | `/diplom_practice_attributes` | `postDiplomPracticeAttributes` |
| `GET` | `/diplom_practice_attributes/{p1}` | `getDiplomPracticeAttributesById` |
| `PUT` | `/diplom_practice_attributes/{p1}` | `putDiplomPracticeAttributesById` |
| `DELETE` | `/diplom_practice_attributes/{p1}` | `deleteDiplomPracticeAttributesById` |
| `GET` | `/districts` | `getDistricts` |
| `GET` | `/districts/find_by_county_name` | `getDistrictsFindByCountyName` |
| `GET` | `/districts/find_by_name` | `getDistrictsFindByName` |
| `GET` | `/education_duration` | `getEducationDuration` |
| `GET` | `/education_from` | `getEducationFrom` |
| `GET` | `/education_levels` | `getEducationLevels` |
| `GET` | `/education_levels/{p1}` | `getEducationLevelsByEducationLevelId` |
| `GET` | `/education_programs` | `getEducationPrograms` |
| `GET` | `/emias_medical_recommendations` | `getEmiasMedicalRecommendations` |
| `POST` | `/emias_medical_recommendations/person_exemption` | `postEmiasMedicalRecommendationsPersonExemption` |
| `POST` | `/emias_medical_recommendations/physical_training` | `postEmiasMedicalRecommendationsPhysicalTraining` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/event_tem` | `getEventTem` |
| `GET` | `/ex_mentors` | `getExMentors` |
| `GET` | `/exam/marks` | `getExamMarks` |
| `POST` | `/exam/marks` | `postExamMarks` |
| `PUT` | `/exam/marks/{p1}` | `putExamMarksByExamMarkId` |
| `DELETE` | `/exam/marks/{p1}` | `deleteExamMarksByExamMarkId` |
| `GET` | `/exam/subjects` | `getExamSubjects` |
| `GET` | `/examination_mark` | `getExaminationMark` |
| `POST` | `/examination_mark` | `postExaminationMark` |
| `PUT` | `/examination_mark/{p1}` | `putExaminationMarkByExaminationMarkId` |
| `DELETE` | `/examination_mark/{p1}` | `deleteExaminationMarkByExaminationMarkId` |
| `GET` | `/examination_subjects` | `getExaminationSubjects` |
| `GET` | `/examination_subjects/report` | `getExaminationSubjectsReport` |
| `PUT` | `/examination_subjects/{p1}` | `putExaminationSubjectsByExaminationSubjectClassLevelId` |
| `GET` | `/fgos_versions` | `getFgosVersions` |
| `GET` | `/final_marks` | `getFinalMarks` |
| `POST` | `/final_marks` | `postFinalMarks` |
| `GET` | `/final_marks/average` | `getFinalMarksAverage` |
| `POST` | `/final_marks/mass` | `postFinalMarksMass` |
| `GET` | `/final_marks/{p1}` | `getFinalMarksByFinalMarkId` |
| `PUT` | `/final_marks/{p1}` | `putFinalMarksByFinalMarkId` |
| `DELETE` | `/final_marks/{p1}` | `deleteFinalMarksByFinalMarkId` |
| `GET` | `/global_settings` | `getGlobalSettings` |
| `GET` | `/global_settings/value` | `getGlobalSettingsValue` |
| `PUT` | `/global_settings/{p1}` | `putGlobalSettingsByGlobalSettingId` |
| `GET` | `/grade_systems` | `getGradeSystems` |
| `POST` | `/grade_systems` | `postGradeSystems` |
| `GET` | `/grade_systems/criteria/{p1}` | `getGradeSystemsCriteriaByGradeSystemId` |
| `POST` | `/grade_systems/grade` | `postGradeSystemsGrade` |
| `GET` | `/grade_systems/grade/{p1}` | `getGradeSystemsGradeById` |
| `POST` | `/grade_systems/grade_by_ids` | `postGradeSystemsGradeByIds` |
| `GET` | `/grade_systems/{p1}` | `getGradeSystemsByGradeSystemId` |
| `PUT` | `/grade_systems/{p1}` | `putGradeSystemsByGradeSystemId` |
| `PUT` | `/hide_parent_users/{p1}` | `putHideParentUsersByHideParentUserId` |
| `GET` | `/home_base_periods` | `getHomeBasePeriods` |
| `POST` | `/home_base_periods` | `postHomeBasePeriods` |
| `GET` | `/home_base_periods/{p1}` | `getHomeBasePeriodsByHomeBasePeriodId` |
| `PUT` | `/home_base_periods/{p1}` | `putHomeBasePeriodsByHomeBasePeriodId` |
| `DELETE` | `/home_base_periods/{p1}` | `deleteHomeBasePeriodsByHomeBasePeriodId` |
| `DELETE` | `/home_base_periods/{p1}/check` | `deleteHomeBasePeriodsByHomeBasePeriodIdCheck` |
| `GET` | `/homework_absences` | `getHomeworkAbsences` |
| `POST` | `/homework_absences` | `postHomeworkAbsences` |
| `GET` | `/homework_absences/{p1}` | `getHomeworkAbsencesByHomeworkAbsenceId` |
| `PUT` | `/homework_absences/{p1}` | `putHomeworkAbsencesByHomeworkAbsenceId` |
| `DELETE` | `/homework_absences/{p1}` | `deleteHomeworkAbsencesByHomeworkAbsenceId` |
| `GET` | `/homework_changelogs` | `getHomeworkChangelogs` |
| `GET` | `/homework_changelogs/updated` | `getHomeworkChangelogsUpdated` |
| `GET` | `/homework_entries` | `getHomeworkEntries` |
| `POST` | `/homework_entries` | `postHomeworkEntries` |
| `GET` | `/homework_entries/{p1}` | `getHomeworkEntriesByHomeworkEntryId` |
| `PUT` | `/homework_entries/{p1}` | `putHomeworkEntriesByHomeworkEntryId` |
| `DELETE` | `/homework_entries/{p1}` | `deleteHomeworkEntriesByHomeworkEntryId` |
| `GET` | `/homework_entry_comments` | `getHomeworkEntryComments` |
| `POST` | `/homework_entry_comments` | `postHomeworkEntryComments` |
| `GET` | `/homework_entry_comments/{p1}` | `getHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `PUT` | `/homework_entry_comments/{p1}` | `putHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `DELETE` | `/homework_entry_comments/{p1}` | `deleteHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `POST` | `/homework_entry_student_answer` | `postHomeworkEntryStudentAnswer` |
| `PUT` | `/homework_entry_student_answer/{p1}` | `putHomeworkEntryStudentAnswerById` |
| `POST` | `/homework_entry_teacher_answer` | `postHomeworkEntryTeacherAnswer` |
| `PUT` | `/homework_entry_teacher_answer/{p1}` | `putHomeworkEntryTeacherAnswerById` |
| `GET` | `/homework_presence` | `getHomeworkPresence` |
| `GET` | `/homeworks` | `getHomeworks` |
| `POST` | `/homeworks` | `postHomeworks` |
| `GET` | `/homeworks/check_access` | `getHomeworksCheckAccess` |
| `PUT` | `/homeworks/date_for/{p1}` | `putHomeworksDateForByHomeworkId` |
| `GET` | `/homeworks/postponed` | `getHomeworksPostponed` |
| `GET` | `/homeworks/{p1}` | `getHomeworksByHomeworkId` |
| `PUT` | `/homeworks/{p1}` | `putHomeworksByHomeworkId` |
| `DELETE` | `/homeworks/{p1}` | `deleteHomeworksByHomeworkId` |
| `DELETE` | `/homeworks/{p1}/forever` | `deleteHomeworksByHomeworkIdForever` |
| `GET` | `/homeworks/{p1}/restore` | `getHomeworksByHomeworkIdRestore` |
| `GET` | `/image_building` | `getImageBuilding` |
| `POST` | `/image_building` | `postImageBuilding` |
| `GET` | `/internal_marks` | `getInternalMarks` |
| `POST` | `/internal_marks` | `postInternalMarks` |
| `GET` | `/internal_marks/{p1}` | `getInternalMarksByInternalMarkId` |
| `PUT` | `/internal_marks/{p1}` | `putInternalMarksByInternalMarkId` |
| `DELETE` | `/internal_marks/{p1}` | `deleteInternalMarksByInternalMarksId` |
| `GET` | `/ispp_events` | `getIsppEvents` |
| `GET` | `/ispp_summary/{p1}` | `getIsppSummaryByStudentProfileId` |
| `GET` | `/journals/export` | `getJournalsExport` |
| `GET` | `/journals/get_last_download_date` | `getJournalsGetLastDownloadDate` |
| `GET` | `/journals/get_latest` | `getJournalsGetLatest` |
| `GET` | `/knowledge_fields` | `getKnowledgeFields` |
| `GET` | `/knowledge_fields/{p1}` | `getKnowledgeFieldsByKnowledgeFieldId` |
| `GET` | `/lesson_comments` | `getLessonComments` |
| `POST` | `/lesson_comments` | `postLessonComments` |
| `GET` | `/lesson_comments/{p1}` | `getLessonCommentsByLessonCommentId` |
| `PUT` | `/lesson_comments/{p1}` | `putLessonCommentsByLessonCommentId` |
| `DELETE` | `/lesson_comments/{p1}` | `deleteLessonCommentsByLessonCommentId` |
| `GET` | `/lms_proxy/clearCache` | `getLmsProxyClearCache` |
| `GET` | `/lms_proxy/getCacheNames` | `getLmsProxyGetCacheNames` |
| `GET` | `/lms_proxy/{p1}` | `getLmsProxyByEntity` |
| `POST` | `/lms_proxy/{p1}` | `postLmsProxyByEntity` |
| `PUT` | `/lms_proxy/{p1}` | `putLmsProxyByEntity` |
| `PATCH` | `/lms_proxy/{p1}` | `patchLmsProxyByEntity` |
| `DELETE` | `/lms_proxy/{p1}` | `deleteLmsProxyByEntity` |
| `HEAD` | `/lms_proxy/{p1}` | `headLmsProxyByEntity` |
| `OPTIONS` | `/lms_proxy/{p1}` | `optionsLmsProxyByEntity` |
| `GET` | `/lms_proxy/{p1}/*` | `getLmsProxyByEntityStar` |
| `POST` | `/lms_proxy/{p1}/*` | `postLmsProxyByEntityStar` |
| `PUT` | `/lms_proxy/{p1}/*` | `putLmsProxyByEntityStar` |
| `PATCH` | `/lms_proxy/{p1}/*` | `patchLmsProxyByEntityStar` |
| `DELETE` | `/lms_proxy/{p1}/*` | `deleteLmsProxyByEntityStar` |
| `HEAD` | `/lms_proxy/{p1}/*` | `headLmsProxyByEntityStar` |
| `OPTIONS` | `/lms_proxy/{p1}/*` | `optionsLmsProxyByEntityStar` |
| `GET` | `/lms_proxy/{p1}/*/*` | `getLmsProxyByEntityStarStar` |
| `POST` | `/lms_proxy/{p1}/*/*` | `postLmsProxyByEntityStarStar` |
| `PUT` | `/lms_proxy/{p1}/*/*` | `putLmsProxyByEntityStarStar` |
| `PATCH` | `/lms_proxy/{p1}/*/*` | `patchLmsProxyByEntityStarStar` |
| `DELETE` | `/lms_proxy/{p1}/*/*` | `deleteLmsProxyByEntityStarStar` |
| `HEAD` | `/lms_proxy/{p1}/*/*` | `headLmsProxyByEntityStarStar` |
| `OPTIONS` | `/lms_proxy/{p1}/*/*` | `optionsLmsProxyByEntityStarStar` |
| `GET` | `/locations` | `getLocations` |
| `GET` | `/locations/{p1}` | `getLocationsByLocationId` |
| `GET` | `/mark_distrib` | `getMarkDistrib` |
| `GET` | `/marks` | `getMarks` |
| `POST` | `/marks` | `postMarks` |
| `POST` | `/marks/by_homework` | `postMarksByHomework` |
| `GET` | `/marks/marks_presence` | `getMarksMarksPresence` |
| `GET` | `/marks/requires_decisions` | `getMarksRequiresDecisions` |
| `GET` | `/marks/{p1}` | `getMarksByMarkId` |
| `PUT` | `/marks/{p1}` | `putMarksByMarkId` |
| `DELETE` | `/marks/{p1}` | `deleteMarksByMarkId` |
| `GET` | `/marks/{p1}/restore` | `getMarksByMarkIdRestore` |
| `POST` | `/marks_kr_attachments` | `postMarksKrAttachments` |
| `DELETE` | `/marks_kr_attachments` | `deleteMarksKrAttachments` |
| `POST` | `/marks_kr_attachments/by_marks` | `postMarksKrAttachmentsByMarks` |
| `POST` | `/marks_kr_attachments/storage_access` | `postMarksKrAttachmentsStorageAccess` |
| `GET` | `/match_deleted_lessons/attendances/start_match` | `getMatchDeletedLessonsAttendancesStartMatch` |
| `GET` | `/match_deleted_lessons/marks/start_match` | `getMatchDeletedLessonsMarksStartMatch` |
| `GET` | `/match_deleted_lessons/{p1}/status` | `getMatchDeletedLessonsByEntityStatus` |
| `GET` | `/merge_profiles` | `getMergeProfiles` |
| `GET` | `/mock/external_context_usage` | `getMockExternalContextUsage` |
| `GET` | `/mock/external_context_usage/disabled` | `getMockExternalContextUsageDisabled` |
| `GET` | `/nonattendance_reasons` | `getNonattendanceReasons` |
| `POST` | `/nonattendance_reasons` | `postNonattendanceReasons` |
| `GET` | `/nonattendance_reasons/{p1}/` | `getNonattendanceReasonsByNonattendanceReasonId` |
| `PUT` | `/nonattendance_reasons/{p1}/` | `putNonattendanceReasonsByNonattendanceReasonId` |
| `DELETE` | `/nonattendance_reasons/{p1}/` | `deleteNonattendanceReasonsByNonattendanceReasonId` |
| `GET` | `/object_status_ref` | `getObjectStatusRef` |
| `PUT` | `/object_status_ref` | `putObjectStatusRef` |
| `GET` | `/object_status_ref/list_by_filter` | `getObjectStatusRefListByFilter` |
| `GET` | `/olympiads/levels` | `getOlympiadsLevels` |
| `GET` | `/olympiads/subjects` | `getOlympiadsSubjects` |
| `DELETE` | `/olympiads/{p1}` | `deleteOlympiadsByOlympiadId` |
| `GET` | `/parent_subjects/selected` | `getParentSubjectsSelected` |
| `GET` | `/periods` | `getPeriods` |
| `GET` | `/periods/{p1}` | `getPeriodsByPeriodId` |
| `GET` | `/periods_schedules` | `getPeriodsSchedules` |
| `POST` | `/periods_schedules` | `postPeriodsSchedules` |
| `GET` | `/periods_schedules/child/{p1}` | `getPeriodsSchedulesChildByPeriodScheduleId` |
| `DELETE` | `/periods_schedules/periods/{p1}` | `deletePeriodsSchedulesPeriodsByPeriodId` |
| `GET` | `/periods_schedules/semester` | `getPeriodsSchedulesSemester` |
| `POST` | `/periods_schedules/semester` | `postPeriodsSchedulesSemester` |
| `GET` | `/periods_schedules/semester/{p1}` | `getPeriodsSchedulesSemesterById` |
| `PUT` | `/periods_schedules/semester/{p1}` | `putPeriodsSchedulesSemesterById` |
| `DELETE` | `/periods_schedules/semester/{p1}` | `deletePeriodsSchedulesSemesterById` |
| `GET` | `/periods_schedules/{p1}` | `getPeriodsSchedulesByPeriodScheduleId` |
| `PUT` | `/periods_schedules/{p1}` | `putPeriodsSchedulesByPeriodScheduleId` |
| `DELETE` | `/periods_schedules/{p1}` | `deletePeriodsSchedulesByPeriodScheduleId` |
| `POST` | `/periods_schedules/{p1}/copy` | `postPeriodsSchedulesByPeriodScheduleIdCopy` |
| `POST` | `/periods_schedules/{p1}/periods` | `postPeriodsSchedulesByPeriodScheduleIdPeriods` |
| `PUT` | `/periods_schedules/{p1}/periods/{p2}` | `putPeriodsSchedulesByPeriodScheduleIdPeriodsByPeriodId` |
| `PUT` | `/periods_schedules/{p1}/template/{p2}` | `putPeriodsSchedulesByPeriodScheduleIdTemplateByPeriodScheduleTemplateId` |
| `GET` | `/periods_schedules_spo_reports/{p1}` | `getPeriodsSchedulesSpoReportsById` |
| `GET` | `/print_config` | `getPrintConfig` |
| `POST` | `/print_config` | `postPrintConfig` |
| `PUT` | `/print_config/{p1}` | `putPrintConfigByPrintConfigId` |
| `GET` | `/professions` | `getProfessions` |
| `GET` | `/profile_class_unit_version/{p1}` | `getProfileClassUnitVersionByProfileId` |
| `GET` | `/profile_orders` | `getProfileOrders` |
| `GET` | `/profile_rights` | `getProfileRights` |
| `POST` | `/profile_rights` | `postProfileRights` |
| `DELETE` | `/profile_rights/{p1}` | `deleteProfileRightsByProfileId` |
| `DELETE` | `/profile_rights/{p1}/{p2}` | `deleteProfileRightsByProfileIdByRightId` |
| `GET` | `/profile_subscriptions` | `getProfileSubscriptions` |
| `POST` | `/profile_subscriptions` | `postProfileSubscriptions` |
| `GET` | `/profile_subscriptions/{p1}` | `getProfileSubscriptionsByProfileSubscriptionId` |
| `PUT` | `/profile_subscriptions/{p1}` | `putProfileSubscriptionsByProfileSubscriptionId` |
| `DELETE` | `/profile_subscriptions/{p1}` | `deleteProfileSubscriptionsByProfileSubscriptionId` |
| `GET` | `/profiles` | `getProfiles` |
| `GET` | `/profiles/{p1}` | `getProfilesByProfileId` |
| `GET` | `/qualification` | `getQualification` |
| `GET` | `/registry_status` | `getRegistryStatus` |
| `GET` | `/registry_students` | `getRegistryStudents` |
| `GET` | `/registry_teachers` | `getRegistryTeachers` |
| `GET` | `/reports/sanpin_schedule` | `getReportsSanpinSchedule` |
| `GET` | `/requires_decisions/count` | `getRequiresDecisionsCount` |
| `GET` | `/requires_decisions/filter/groups` | `getRequiresDecisionsFilterGroups` |
| `GET` | `/requires_decisions/group_without_final_marks` | `getRequiresDecisionsGroupWithoutFinalMarks` |
| `GET` | `/requires_decisions/journal_checks` | `getRequiresDecisionsJournalChecks` |
| `GET` | `/requires_decisions/students_without_curricula` | `getRequiresDecisionsStudentsWithoutCurricula` |
| `GET` | `/requires_decisions/test_lessons` | `getRequiresDecisionsTestLessons` |
| `GET` | `/rights` | `getRights` |
| `GET` | `/rights/{p1}` | `getRightsByRightId` |
| `GET` | `/room_categories` | `getRoomCategories` |
| `GET` | `/room_types` | `getRoomTypes` |
| `POST` | `/room_types` | `postRoomTypes` |
| `GET` | `/room_types/{p1}` | `getRoomTypesByRoomTypeId` |
| `PUT` | `/room_types/{p1}` | `putRoomTypesByRoomTypeId` |
| `DELETE` | `/room_types/{p1}` | `deleteRoomTypesByRoomTypeId` |
| `GET` | `/rooms` | `getRooms` |
| `POST` | `/rooms` | `postRooms` |
| `GET` | `/rooms/{p1}` | `getRoomsByRoomId` |
| `PUT` | `/rooms/{p1}` | `putRoomsByRoomId` |
| `DELETE` | `/rooms/{p1}` | `deleteRoomsByRoomId` |
| `POST` | `/s3_attachments/storage_access` | `postS3AttachmentsStorageAccess` |
| `GET` | `/school_attestation_meta` | `getSchoolAttestationMeta` |
| `POST` | `/school_attestation_meta` | `postSchoolAttestationMeta` |
| `GET` | `/school_attestation_meta/{p1}` | `getSchoolAttestationMetaBySchoolAttestationMetaId` |
| `PUT` | `/school_attestation_meta/{p1}` | `putSchoolAttestationMetaBySchoolAttestationMetaId` |
| `DELETE` | `/school_attestation_meta/{p1}` | `deleteSchoolAttestationMetaBySchoolAttestationMetaId` |
| `GET` | `/school_settings` | `getSchoolSettings` |
| `PUT` | `/school_settings` | `putSchoolSettings` |
| `POST` | `/school_settings/attachment` | `postSchoolSettingsAttachment` |
| `DELETE` | `/school_settings/attachment/{p1}` | `deleteSchoolSettingsAttachmentBySchoolSettingAttachmentId` |
| `GET` | `/school_settings/average_mark_ranges` | `getSchoolSettingsAverageMarkRanges` |
| `GET` | `/school_settings/get_setting` | `getSchoolSettingsGetSetting` |
| `PUT` | `/school_settings/update_setting` | `putSchoolSettingsUpdateSetting` |
| `PUT` | `/school_settings/{p1}/average_mark_ranges` | `putSchoolSettingsBySchoolSettingIdAverageMarkRanges` |
| `GET` | `/schools` | `getSchools` |
| `PUT` | `/schools/acting_director_info/{p1}` | `putSchoolsActingDirectorInfoBySchoolId` |
| `GET` | `/schools/county` | `getSchoolsCounty` |
| `GET` | `/schools/school_renaming` | `getSchoolsSchoolRenaming` |
| `POST` | `/schools/school_renaming` | `postSchoolsSchoolRenaming` |
| `PUT` | `/schools/school_renaming/{p1}` | `putSchoolsSchoolRenamingById` |
| `DELETE` | `/schools/school_renaming/{p1}` | `deleteSchoolsSchoolRenamingById` |
| `GET` | `/schools/{p1}` | `getSchoolsBySchoolId` |
| `GET` | `/shown_tutorials` | `getShownTutorials` |
| `POST` | `/shown_tutorials` | `postShownTutorials` |
| `PUT` | `/shown_tutorials/{p1}` | `putShownTutorialsByShownTutorialId` |
| `GET` | `/split_chat/can_create_or_delete_subscription` | `getSplitChatCanCreateOrDeleteSubscription` |
| `GET` | `/split_chat/check_admin_for_user` | `getSplitChatCheckAdminForUser` |
| `GET` | `/split_chat/filters_reported_messages` | `getSplitChatFiltersReportedMessages` |
| `GET` | `/split_chat/get_profile_full_name` | `getSplitChatGetProfileFullName` |
| `GET` | `/split_chat/get_profile_id_by_search_string` | `getSplitChatGetProfileIdBySearchString` |
| `GET` | `/split_chat/get_profiles_info` | `getSplitChatGetProfilesInfo` |
| `GET` | `/split_chat/get_system_profile_id` | `getSplitChatGetSystemProfileId` |
| `GET` | `/split_chat/load_patterns` | `getSplitChatLoadPatterns` |
| `GET` | `/stationery` | `getStationery` |
| `POST` | `/stationery` | `postStationery` |
| `GET` | `/stationery/delete` | `getStationeryDelete` |
| `GET` | `/stationery/{p1}` | `getStationeryByStationeryId` |
| `PUT` | `/stationery/{p1}` | `putStationeryByStationeryId` |
| `DELETE` | `/stationery/{p1}` | `deleteStationeryByStationeryId` |
| `GET` | `/student_bag` | `getStudentBag` |
| `POST` | `/student_bag` | `postStudentBag` |
| `GET` | `/student_bag/{p1}` | `getStudentBagByStudentBagId` |
| `PUT` | `/student_bag/{p1}` | `putStudentBagByStudentBagId` |
| `DELETE` | `/student_bag/{p1}` | `deleteStudentBagByStudentBagId` |
| `GET` | `/student_digests` | `getStudentDigests` |
| `POST` | `/student_digests` | `postStudentDigests` |
| `PUT` | `/student_digests` | `putStudentDigests` |
| `GET` | `/student_digests/{p1}` | `getStudentDigestsByStudentDigestId` |
| `DELETE` | `/student_digests/{p1}` | `deleteStudentDigestsByStudentDigestId` |
| `GET` | `/student_homeworks` | `getStudentHomeworks` |
| `GET` | `/student_homeworks/{p1}` | `getStudentHomeworksByStudentHomeworkId` |
| `PUT` | `/student_homeworks/{p1}` | `putStudentHomeworksByStudentHomeworkId` |
| `GET` | `/student_homeworks_discrepancy` | `getStudentHomeworksDiscrepancy` |
| `POST` | `/student_homeworks_discrepancy` | `postStudentHomeworksDiscrepancy` |
| `GET` | `/student_homeworks_discrepancy/{p1}` | `getStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `PUT` | `/student_homeworks_discrepancy/{p1}` | `putStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `DELETE` | `/student_homeworks_discrepancy/{p1}` | `deleteStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `GET` | `/student_markers` | `getStudentMarkers` |
| `POST` | `/student_markers` | `postStudentMarkers` |
| `PUT` | `/student_markers/{p1}` | `putStudentMarkersByStudentMarkersId` |
| `DELETE` | `/student_markers/{p1}` | `deleteStudentMarkersByStudentMarkersId` |
| `GET` | `/student_profiles` | `getStudentProfiles` |
| `POST` | `/student_profiles/eks_cmd_message` | `postStudentProfilesEksCmdMessage` |
| `GET` | `/student_profiles/requires_decisions` | `getStudentProfilesRequiresDecisions` |
| `GET` | `/student_profiles/{p1}` | `getStudentProfilesByStudentProfileId` |
| `PUT` | `/student_profiles/{p1}` | `putStudentProfilesByStudentProfileId` |
| `GET` | `/study_books` | `getStudyBooks` |
| `POST` | `/study_books` | `postStudyBooks` |
| `GET` | `/study_books/delete` | `getStudyBooksDelete` |
| `GET` | `/study_books/{p1}` | `getStudyBooksByStudyBookId` |
| `PUT` | `/study_books/{p1}` | `putStudyBooksByStudyBookId` |
| `DELETE` | `/study_books/{p1}` | `deleteStudyBooksByStudyBookId` |
| `GET` | `/study_modes` | `getStudyModes` |
| `GET` | `/study_profiles` | `getStudyProfiles` |
| `GET` | `/subjects` | `getSubjects` |
| `POST` | `/subjects` | `postSubjects` |
| `GET` | `/subjects/clear_cache` | `getSubjectsClearCache` |
| `GET` | `/subjects/examination` | `getSubjectsExamination` |
| `GET` | `/subjects/requires_decisions` | `getSubjectsRequiresDecisions` |
| `GET` | `/subjects/selected` | `getSubjectsSelected` |
| `GET` | `/subjects/{p1}` | `getSubjectsBySubjectId` |
| `PUT` | `/subjects/{p1}` | `putSubjectsBySubjectId` |
| `DELETE` | `/subjects/{p1}` | `deleteSubjectsBySubjectId` |
| `GET` | `/subjects/{p1}/restore` | `getSubjectsBySubjectIdRestore` |
| `GET` | `/subscriptions` | `getSubscriptions` |
| `POST` | `/subscriptions` | `postSubscriptions` |
| `GET` | `/subscriptions/{p1}` | `getSubscriptionsBySubscriptionId` |
| `PUT` | `/subscriptions/{p1}` | `putSubscriptionsBySubscriptionId` |
| `DELETE` | `/subscriptions/{p1}` | `deleteSubscriptionsBySubscriptionId` |
| `GET` | `/subsystems` | `getSubsystems` |
| `GET` | `/subsystems/{p1}` | `getSubsystemsBySubsystemId` |
| `GET` | `/targeting` | `getTargeting` |
| `GET` | `/teacher_logs` | `getTeacherLogs` |
| `GET` | `/teacher_profiles` | `getTeacherProfiles` |
| `POST` | `/teacher_profiles` | `postTeacherProfiles` |
| `DELETE` | `/teacher_profiles/dismiss/{p1}` | `deleteTeacherProfilesDismissByTeacherProfileId` |
| `GET` | `/teacher_profiles/requires_decisions` | `getTeacherProfilesRequiresDecisions` |
| `GET` | `/teacher_profiles/selected` | `getTeacherProfilesSelected` |
| `GET` | `/teacher_profiles/{p1}` | `getTeacherProfilesByTeacherProfileId` |
| `PUT` | `/teacher_profiles/{p1}` | `putTeacherProfilesByTeacherProfileId` |
| `DELETE` | `/teacher_profiles/{p1}` | `deleteTeacherProfilesByTeacherProfileId` |
| `PATCH` | `/teacher_profiles/{p1}/confirm_dismission` | `patchTeacherProfilesByTeacherProfileIdConfirmDismission` |
| `GET` | `/templates` | `getTemplates` |
| `GET` | `/training_camp` | `getTrainingCamp` |
| `GET` | `/user_relationships` | `getUserRelationships` |
| `POST` | `/user_relationships` | `postUserRelationships` |
| `GET` | `/user_relationships/{p1}` | `getUserRelationshipsByUserRelationshipId` |
| `PUT` | `/user_relationships/{p1}` | `putUserRelationshipsByUserRelationshipId` |
| `DELETE` | `/user_relationships/{p1}` | `deleteUserRelationshipsByUserRelationshipId` |
| `GET` | `/week_days` | `getWeekDays` |
| `POST` | `/week_days/week` | `postWeekDaysWeek` |
| `GET` | `/week_days/{p1}` | `getWeekDaysByWeekDayId` |
| `PUT` | `/week_days/{p1}` | `putWeekDaysByWeekDayId` |

## PlanSpoApi

База `planPath` (СПО): `/api/profeducation/plan/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/academic_years/{p1}/can_edit_parallel_curriculum_students` | `getAcademicYearsByAcademicYearIdCanEditParallelCurriculumStudents` |
| `PUT` | `/cache/invalidate_file_template` | `putCacheInvalidateFileTemplate` |
| `GET` | `/calendar_lessons` | `getCalendarLessons` |
| `GET` | `/calendar_plans` | `getCalendarPlans` |
| `POST` | `/calendar_plans` | `postCalendarPlans` |
| `GET` | `/calendar_plans/attestation_lessons` | `getCalendarPlansAttestationLessons` |
| `POST` | `/calendar_plans/for_group/{p1}` | `postCalendarPlansForGroupByGroupId` |
| `GET` | `/calendar_plans/info` | `getCalendarPlansInfo` |
| `GET` | `/calendar_plans/plan_lesson/{p1}` | `getCalendarPlansPlanLessonByLessonPlanId` |
| `PUT` | `/calendar_plans/plan_lesson/{p1}` | `putCalendarPlansPlanLessonByLessonPlanId` |
| `GET` | `/calendar_plans/{p1}` | `getCalendarPlansByPlanId` |
| `PUT` | `/calendar_plans/{p1}` | `putCalendarPlansByPlanId` |
| `DELETE` | `/calendar_plans/{p1}` | `deleteCalendarPlansByPlanId` |
| `POST` | `/calendar_plans/{p1}/finish` | `postCalendarPlansByPlanIdFinish` |
| `GET` | `/calendar_plans/{p1}/lessons` | `getCalendarPlansByPlanIdLessons` |
| `GET` | `/calendar_plans/{p1}/lessons/{p2}` | `getCalendarPlansByPlanIdLessonsByLessonId` |
| `PUT` | `/calendar_plans/{p1}/lessons/{p2}` | `putCalendarPlansByPlanIdLessonsByLessonId` |
| `POST` | `/calendar_plans/{p1}/recalc` | `postCalendarPlansByPlanIdRecalc` |
| `GET` | `/check_errbit` | `getCheckErrbit` |
| `GET` | `/class_units/{p1}/students` | `getClassUnitsByClassUnitIdStudents` |
| `GET` | `/class_units/{p1}/students/by-groups` | `getClassUnitsByClassUnitIdStudentsByGroups` |
| `GET` | `/class_units/{p1}/students/groups` | `getClassUnitsByClassUnitIdStudentsGroups` |
| `GET` | `/class_units/{p1}/subjects/subgroups` | `getClassUnitsByClassUnitIdSubjectsSubgroups` |
| `GET` | `/course_lesson_topic_results` | `getCourseLessonTopicResults` |
| `POST` | `/course_lesson_topic_results` | `postCourseLessonTopicResults` |
| `GET` | `/course_lesson_topic_results/{p1}` | `getCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `PUT` | `/course_lesson_topic_results/{p1}` | `putCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `DELETE` | `/course_lesson_topic_results/{p1}` | `deleteCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `POST` | `/course_lesson_topic_results/{p1}/copy` | `postCourseLessonTopicResultsByCourseLessonTopicResultIdCopy` |
| `GET` | `/distance_lessons` | `getDistanceLessons` |
| `POST` | `/distance_lessons` | `postDistanceLessons` |
| `PUT` | `/distance_lessons` | `putDistanceLessons` |
| `DELETE` | `/distance_lessons/{p1}` | `deleteDistanceLessonsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/group_comments` | `getGroupComments` |
| `POST` | `/group_comments` | `postGroupComments` |
| `GET` | `/group_comments/{p1}` | `getGroupCommentsById` |
| `PUT` | `/group_comments/{p1}` | `putGroupCommentsById` |
| `DELETE` | `/group_comments/{p1}` | `deleteGroupCommentsById` |
| `GET` | `/group_students` | `getGroupStudents` |
| `POST` | `/group_students` | `postGroupStudents` |
| `GET` | `/group_students/{p1}` | `getGroupStudentsByAssignmentId` |
| `PUT` | `/group_students/{p1}` | `putGroupStudentsByAssignmentId` |
| `DELETE` | `/group_students/{p1}` | `deleteGroupStudentsByAssignmentId` |
| `PUT` | `/group_students/{p1}/restore` | `putGroupStudentsByAssignmentIdRestore` |
| `PUT` | `/group_teacher_loads/{p1}` | `putGroupTeacherLoadsById` |
| `GET` | `/groups` | `getGroups` |
| `POST` | `/groups` | `postGroups` |
| `GET` | `/groups/assignments` | `getGroupsAssignments` |
| `GET` | `/groups/groups_student_for_homework` | `getGroupsGroupsStudentForHomework` |
| `GET` | `/groups/incompatible` | `getGroupsIncompatible` |
| `GET` | `/groups/recommended` | `getGroupsRecommended` |
| `GET` | `/groups/unattached` | `getGroupsUnattached` |
| `GET` | `/groups/{p1}` | `getGroupsByGroupId` |
| `PUT` | `/groups/{p1}` | `putGroupsByGroupId` |
| `DELETE` | `/groups/{p1}` | `deleteGroupsByGroupId` |
| `GET` | `/groups/{p1}/attestation_forms` | `getGroupsByGroupIdAttestationForms` |
| `GET` | `/groups/{p1}/attestation_forms_check` | `getGroupsByMetagroupIdAttestationFormsCheck` |
| `GET` | `/groups/{p1}/connection` | `getGroupsByGroupIdConnection` |
| `GET` | `/groups/{p1}/load` | `getGroupsByGroupIdLoad` |
| `POST` | `/import/lesson_plan` | `postImportLessonPlan` |
| `POST` | `/individual_curriculum` | `postIndividualCurriculum` |
| `GET` | `/individual_curriculum/{p1}` | `getIndividualCurriculumByIupProcessId` |
| `GET` | `/journal_checks` | `getJournalChecks` |
| `POST` | `/journal_checks` | `postJournalChecks` |
| `PATCH` | `/journal_checks/finish/{p1}` | `patchJournalChecksFinishById` |
| `GET` | `/journal_checks/{p1}` | `getJournalChecksById` |
| `PUT` | `/journal_checks/{p1}` | `putJournalChecksById` |
| `PATCH` | `/journal_checks/{p1}` | `patchJournalChecksById` |
| `DELETE` | `/journal_checks/{p1}` | `deleteJournalChecksByJournalCheckId` |
| `PUT` | `/journal_checks/{p1}/remark/{p2}` | `putJournalChecksByJournalCheckIdRemarkById` |
| `DELETE` | `/journal_checks/{p1}/remark/{p2}` | `deleteJournalChecksByJournalCheckIdRemarkById` |
| `PUT` | `/journal_checks/{p1}/view` | `putJournalChecksByJournalCheckIdView` |
| `GET` | `/lesson_modules` | `getLessonModules` |
| `GET` | `/lesson_plan_meta/parent` | `getLessonPlanMetaParent` |
| `POST` | `/lesson_plan_meta/parent` | `postLessonPlanMetaParent` |
| `GET` | `/lesson_plan_meta/parent/{p1}` | `getLessonPlanMetaParentById` |
| `PUT` | `/lesson_plan_meta/parent/{p1}` | `putLessonPlanMetaParentByCourseLessonPlansSpoId` |
| `DELETE` | `/lesson_plan_meta/parent/{p1}` | `deleteLessonPlanMetaParentByCourseLessonPlansSpoId` |
| `GET` | `/lesson_plans` | `getLessonPlans` |
| `POST` | `/lesson_plans` | `postLessonPlans` |
| `PUT` | `/lesson_plans/bind_material_to_lesson` | `putLessonPlansBindMaterialToLesson` |
| `GET` | `/lesson_plans/file_templates` | `getLessonPlansFileTemplates` |
| `GET` | `/lesson_plans/parent` | `getLessonPlansParent` |
| `POST` | `/lesson_plans/parent` | `postLessonPlansParent` |
| `POST` | `/lesson_plans/parent/by_group/{p1}` | `postLessonPlansParentByGroupByTemplateGroupId` |
| `GET` | `/lesson_plans/parent/{p1}` | `getLessonPlansParentById` |
| `PUT` | `/lesson_plans/parent/{p1}` | `putLessonPlansParentById` |
| `DELETE` | `/lesson_plans/parent/{p1}` | `deleteLessonPlansParentById` |
| `GET` | `/lesson_plans/{p1}` | `getLessonPlansByPlanId` |
| `PUT` | `/lesson_plans/{p1}` | `putLessonPlansByPlanId` |
| `DELETE` | `/lesson_plans/{p1}` | `deleteLessonPlansByPlanId` |
| `POST` | `/lesson_plans/{p1}/copy` | `postLessonPlansByPlanIdCopy` |
| `GET` | `/lesson_plans/{p1}/modules` | `getLessonPlansByPlanIdModules` |
| `POST` | `/lesson_plans/{p1}/modules` | `postLessonPlansByPlanIdModules` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}` | `getLessonPlansByPlanIdModulesByModuleId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}` | `putLessonPlansByPlanIdModulesByModuleId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}` | `deleteLessonPlansByPlanIdModulesByModuleId` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics` | `getLessonPlansByPlanIdModulesByModuleIdTopics` |
| `POST` | `/lesson_plans/{p1}/modules/{p2}/topics` | `postLessonPlansByPlanIdModulesByModuleIdTopics` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `putLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `deleteLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessons` |
| `POST` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons` | `postLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessons` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `putLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `deleteLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `GET` | `/lesson_replacements` | `getLessonReplacements` |
| `POST` | `/lesson_replacements` | `postLessonReplacements` |
| `GET` | `/lesson_replacements/{p1}` | `getLessonReplacementsByReplacementId` |
| `PUT` | `/lesson_replacements/{p1}` | `putLessonReplacementsByReplacementId` |
| `DELETE` | `/lesson_replacements/{p1}` | `deleteLessonReplacementsByReplacementId` |
| `GET` | `/lesson_schedule_transfers` | `getLessonScheduleTransfers` |
| `POST` | `/lesson_schedule_transfers` | `postLessonScheduleTransfers` |
| `DELETE` | `/lesson_schedule_transfers/{p1}` | `deleteLessonScheduleTransfersByLessonScheduleTransferId` |
| `GET` | `/lesson_types` | `getLessonTypes` |
| `GET` | `/loads` | `getLoads` |
| `GET` | `/loads/{p1}/frequency` | `getLoadsByAcademicYearIdFrequency` |
| `GET` | `/metagroup_iup` | `getMetagroupIup` |
| `PUT` | `/metagroup_iup/{p1}` | `putMetagroupIupById` |
| `POST` | `/metagroup_iup/{p1}/copy` | `postMetagroupIupByIdCopy` |
| `POST` | `/metagroup_iup_students` | `postMetagroupIupStudents` |
| `POST` | `/metagroup_iup_students/list` | `postMetagroupIupStudentsList` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/parallel_curricula` | `getParallelCurricula` |
| `POST` | `/parallel_curricula` | `postParallelCurricula` |
| `GET` | `/parallel_curricula/additional_info/{p1}` | `getParallelCurriculaAdditionalInfoByClassUnitId` |
| `GET` | `/parallel_curricula/child` | `getParallelCurriculaChild` |
| `GET` | `/parallel_curricula/child/selected` | `getParallelCurriculaChildSelected` |
| `GET` | `/parallel_curricula/child/{p1}` | `getParallelCurriculaChildByParallelCurriculumId` |
| `PUT` | `/parallel_curricula/child/{p1}` | `putParallelCurriculaChildByParallelCurriculumId` |
| `DELETE` | `/parallel_curricula/child/{p1}` | `deleteParallelCurriculaChildByParallelCurriculumId` |
| `GET` | `/parallel_curricula/common_curriculas` | `getParallelCurriculaCommonCurriculas` |
| `POST` | `/parallel_curricula/convert_template` | `postParallelCurriculaConvertTemplate` |
| `PUT` | `/parallel_curricula/subjects/{p1}/load` | `putParallelCurriculaSubjectsByParallelCurriculumIdSubjectIdLoad` |
| `DELETE` | `/parallel_curricula/unlink` | `deleteParallelCurriculaUnlink` |
| `GET` | `/parallel_curricula/{p1}` | `getParallelCurriculaByParallelCurriculumId` |
| `PUT` | `/parallel_curricula/{p1}` | `putParallelCurriculaByParallelCurriculumId` |
| `DELETE` | `/parallel_curricula/{p1}` | `deleteParallelCurriculaByParallelCurriculaSpoId` |
| `GET` | `/parallel_curricula/{p1}/class_units/{p2}/students` | `getParallelCurriculaByParallelCurriculumIdClassUnitsByClassUnitIdStudents` |
| `PUT` | `/parallel_curricula/{p1}/class_units/{p2}/students` | `putParallelCurriculaByParallelCurriculumIdClassUnitsByClassUnitIdStudents` |
| `POST` | `/parallel_curricula/{p1}/copy` | `postParallelCurriculaByFromIdCopy` |
| `DELETE` | `/parallel_curricula/{p1}/empty_groups` | `deleteParallelCurriculaByParallelCurriculumIdEmptyGroups` |
| `GET` | `/parallel_curricula/{p1}/report` | `getParallelCurriculaByParallelCurriculumIdReport` |
| `POST` | `/parallel_curricula/{p1}/subject` | `postParallelCurriculaByParallelCurriculumIdSubject` |
| `PUT` | `/parallel_curricula/{p1}/subject/{p2}/attestation_periods/{p3}` | `putParallelCurriculaByParallelCurriculumIdSubjectBySubjectIdAttestationPeriodsByAttestationPeriodsId` |
| `DELETE` | `/parallel_curricula/{p1}/subjects/{p2}` | `deleteParallelCurriculaByParallelCurriculumIdSubjectsBySubjectId` |
| `POST` | `/parallel_curricula_load/storage_access` | `postParallelCurriculaLoadStorageAccess` |
| `GET` | `/parallel_curriculum_assignments` | `getParallelCurriculumAssignments` |
| `POST` | `/parallel_curriculum_assignments` | `postParallelCurriculumAssignments` |
| `POST` | `/parallel_curriculum_assignments/check` | `postParallelCurriculumAssignmentsCheck` |
| `POST` | `/parallel_curriculum_assignments/checkIgnoreHomebase` | `postParallelCurriculumAssignmentsCheckIgnoreHomebase` |
| `GET` | `/parallel_curriculum_assignments/{p1}` | `getParallelCurriculumAssignmentsById` |
| `PUT` | `/parallel_curriculum_assignments/{p1}` | `putParallelCurriculumAssignmentsById` |
| `DELETE` | `/parallel_curriculum_assignments/{p1}` | `deleteParallelCurriculumAssignmentsById` |
| `PUT` | `/parallel_curriculum_assignments/{p1}/restore` | `putParallelCurriculumAssignmentsByIdRestore` |
| `PUT` | `/ping/test-admin` | `putPingTestAdmin` |
| `GET` | `/ping/{p1}` | `getPingByQuery` |
| `GET` | `/platforms` | `getPlatforms` |
| `POST` | `/referral_groups` | `postReferralGroups` |
| `GET` | `/referral_groups/schools` | `getReferralGroupsSchools` |
| `PUT` | `/referral_groups/{p1}` | `putReferralGroupsById` |
| `DELETE` | `/referral_groups/{p1}` | `deleteReferralGroupsById` |
| `PUT` | `/referral_schedules/{p1}/items/{p2}` | `putReferralSchedulesByScheduleIdItemsByItemId` |
| `GET` | `/results` | `getResults` |
| `GET` | `/rooms` | `getRooms` |
| `GET` | `/schedule_items` | `getScheduleItems` |
| `GET` | `/schedule_items/nearby` | `getScheduleItemsNearby` |
| `GET` | `/schedule_items/short` | `getScheduleItemsShort` |
| `GET` | `/schedule_items/{p1}/accessible_teachers` | `getScheduleItemsByItemIdAccessibleTeachers` |
| `POST` | `/schedule_transfers` | `postScheduleTransfers` |
| `DELETE` | `/schedule_transfers/{p1}` | `deleteScheduleTransfersByTransferId` |
| `GET` | `/schedules` | `getSchedules` |
| `POST` | `/schedules` | `postSchedules` |
| `GET` | `/schedules/allocate` | `getSchedulesAllocate` |
| `GET` | `/schedules/items` | `getSchedulesItems` |
| `PUT` | `/schedules/status` | `putSchedulesStatus` |
| `GET` | `/schedules/statuses` | `getSchedulesStatuses` |
| `DELETE` | `/schedules/weeks` | `deleteSchedulesWeeks` |
| `GET` | `/schedules/{p1}` | `getSchedulesByScheduleId` |
| `PUT` | `/schedules/{p1}` | `putSchedulesByScheduleId` |
| `DELETE` | `/schedules/{p1}` | `deleteSchedulesByScheduleId` |
| `POST` | `/schedules/{p1}/copy` | `postSchedulesByScheduleIdCopy` |
| `POST` | `/schedules/{p1}/copy_check` | `postSchedulesByScheduleIdCopyCheck` |
| `POST` | `/schedules/{p1}/draft_copy` | `postSchedulesByScheduleIdDraftCopy` |
| `GET` | `/schedules/{p1}/draft_items` | `getSchedulesByScheduleIdDraftItems` |
| `POST` | `/schedules/{p1}/draft_items` | `postSchedulesByScheduleIdDraftItems` |
| `PUT` | `/schedules/{p1}/draft_items/{p2}` | `putSchedulesByScheduleIdDraftItemsByDraftItemId` |
| `DELETE` | `/schedules/{p1}/draft_items/{p2}` | `deleteSchedulesByScheduleIdDraftItemsByDraftItemId` |
| `GET` | `/schedules/{p1}/items` | `getSchedulesByScheduleIdItems` |
| `POST` | `/schedules/{p1}/items` | `postSchedulesByScheduleIdItems` |
| `GET` | `/schedules/{p1}/items/{p2}` | `getSchedulesByScheduleIdItemsByItemId` |
| `PUT` | `/schedules/{p1}/items/{p2}` | `putSchedulesByScheduleIdItemsByItemId` |
| `DELETE` | `/schedules/{p1}/items/{p2}` | `deleteSchedulesByScheduleIdItemsByItemId` |
| `GET` | `/school_days/school_days_list` | `getSchoolDaysSchoolDaysList` |
| `GET` | `/school_platform` | `getSchoolPlatform` |
| `PUT` | `/school_platform` | `putSchoolPlatform` |
| `GET` | `/study_levels` | `getStudyLevels` |
| `GET` | `/subject_projects` | `getSubjectProjects` |
| `GET` | `/tasks/{p1}` | `getTasksByTaskId` |
| `GET` | `/teacher_loads` | `getTeacherLoads` |
| `GET` | `/teachers/{p1}` | `getTeachersBySubjectId` |
| `GET` | `/teachers/{p1}/groups` | `getTeachersByTeacherIdGroups` |
| `GET` | `/test_lessons` | `getTestLessons` |
| `PUT` | `/test_lessons` | `putTestLessons` |
| `GET` | `/test_lessons/sanpin` | `getTestLessonsSanpin` |
| `GET` | `/thematic_frames` | `getThematicFrames` |
| `GET` | `/thematic_frames/didactic_units` | `getThematicFramesDidacticUnits` |
| `GET` | `/thematic_plans` | `getThematicPlans` |
| `POST` | `/thematic_plans` | `postThematicPlans` |
| `GET` | `/thematic_plans/{p1}` | `getThematicPlansByPlanId` |
| `PUT` | `/thematic_plans/{p1}` | `putThematicPlansByPlanId` |
| `DELETE` | `/thematic_plans/{p1}` | `deleteThematicPlansByPlanId` |
| `POST` | `/thematic_plans/{p1}/copy` | `postThematicPlansByPlanIdCopy` |
| `GET` | `/thematic_plans/{p1}/modules` | `getThematicPlansByPlanIdModules` |
| `POST` | `/thematic_plans/{p1}/modules` | `postThematicPlansByPlanIdModules` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}` | `getThematicPlansByPlanIdModulesByModuleId` |
| `PUT` | `/thematic_plans/{p1}/modules/{p2}` | `putThematicPlansByPlanIdModulesByModuleId` |
| `DELETE` | `/thematic_plans/{p1}/modules/{p2}` | `deleteThematicPlansByPlanIdModulesByModuleId` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}/topics` | `getThematicPlansByPlanIdModulesByModuleIdTopics` |
| `POST` | `/thematic_plans/{p1}/modules/{p2}/topics` | `postThematicPlansByPlanIdModulesByModuleIdTopics` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `getThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `PUT` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `putThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `DELETE` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `deleteThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `GET` | `/vcs/remote_schedule_items` | `getVcsRemoteScheduleItems` |
| `GET` | `/years` | `getYears` |

## ReportSpoApi

База `reportPath` (СПО): `/api/profeducation/report/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/academic_debt/json` | `getAcademicDebtJson` |
| `GET` | `/academic_debt/xlsx` | `getAcademicDebtXlsx` |
| `GET` | `/ae_control_forms/xlsx` | `getAeControlFormsXlsx` |
| `GET` | `/ae_from_student_words/xlsx` | `getAeFromStudentWordsXlsx` |
| `POST` | `/ae_from_student_words/xlsx` | `postAeFromStudentWordsXlsx` |
| `PUT` | `/ae_from_student_words/xlsx` | `putAeFromStudentWordsXlsx` |
| `PATCH` | `/ae_from_student_words/xlsx` | `patchAeFromStudentWordsXlsx` |
| `DELETE` | `/ae_from_student_words/xlsx` | `deleteAeFromStudentWordsXlsx` |
| `HEAD` | `/ae_from_student_words/xlsx` | `headAeFromStudentWordsXlsx` |
| `OPTIONS` | `/ae_from_student_words/xlsx` | `optionsAeFromStudentWordsXlsx` |
| `GET` | `/attestation_duplicate_registry/{p1}` | `getAttestationDuplicateRegistryById` |
| `GET` | `/attestation_failed/pdf` | `getAttestationFailedPdf` |
| `GET` | `/attestation_failed/xlsx` | `getAttestationFailedXlsx` |
| `GET` | `/attestation_fixation/pdf` | `getAttestationFixationPdf` |
| `GET` | `/attestation_fixation/xlsx` | `getAttestationFixationXlsx` |
| `GET` | `/attestation_sheets/{p1}` | `getAttestationSheetsByType` |
| `GET` | `/attestation_subject_list/{p1}/pdf` | `getAttestationSubjectListByIdPdf` |
| `GET` | `/attestation_subject_list/{p1}/xlsx` | `getAttestationSubjectListByIdXlsx` |
| `GET` | `/attestation_subject_list/{p1}/{p2}/pdf` | `getAttestationSubjectListByIdByLoadPdf` |
| `GET` | `/attestation_subject_list/{p1}/{p2}/xlsx` | `getAttestationSubjectListByIdByLoadXlsx` |
| `GET` | `/avg_marks/json` | `getAvgMarksJson` |
| `GET` | `/avg_marks/xlsx` | `getAvgMarksXlsx` |
| `GET` | `/bag/admin/json` | `getBagAdminJson` |
| `GET` | `/bag/mentor/json` | `getBagMentorJson` |
| `GET` | `/bag/parent/json` | `getBagParentJson` |
| `GET` | `/certificate_marks/pdf` | `getCertificateMarksPdf` |
| `GET` | `/certificate_marks/xlsx` | `getCertificateMarksXlsx` |
| `GET` | `/certificate_numbers/pdf` | `getCertificateNumbersPdf` |
| `GET` | `/certificate_numbers/xlsx` | `getCertificateNumbersXlsx` |
| `GET` | `/certificates_book/xlsx` | `getCertificatesBookXlsx` |
| `GET` | `/consents/xlsx` | `getConsentsXlsx` |
| `GET` | `/control_form/xlsx` | `getControlFormXlsx` |
| `GET` | `/control_forms/xlsx` | `getControlFormsXlsx` |
| `GET` | `/course_lesson_plans_spo/xlsx` | `getCourseLessonPlansSpoXlsx` |
| `POST` | `/digital_homeworks/xlsx` | `postDigitalHomeworksXlsx` |
| `GET` | `/diplom_marks/xlsx` | `getDiplomMarksXlsx` |
| `GET` | `/distance_lesson_periods_report/json` | `getDistanceLessonPeriodsReportJson` |
| `GET` | `/distance_lesson_periods_report/xlsx` | `getDistanceLessonPeriodsReportXlsx` |
| `GET` | `/ec_calendar_plans/xlsx/{p1}` | `getEcCalendarPlansXlsxById` |
| `GET` | `/ec_control_forms/xlsx` | `getEcControlFormsXlsx` |
| `GET` | `/ec_lesson_plan/xlsx` | `getEcLessonPlanXlsx` |
| `GET` | `/education/json` | `getEducationJson` |
| `GET` | `/education/xlsx` | `getEducationXlsx` |
| `GET` | `/exam/xlsx` | `getExamXlsx` |
| `GET` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `getEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `POST` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `postEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `PUT` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `putEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `PATCH` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `patchEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `DELETE` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `deleteEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `HEAD` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `headEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `OPTIONS` | `/ezd_statistics/contingent_and_personal_statistics/send_mail` | `optionsEzdStatisticsContingentAndPersonalStatisticsSendMail` |
| `GET` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `getEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `POST` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `postEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `PUT` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `putEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `PATCH` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `patchEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `DELETE` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `deleteEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `HEAD` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `headEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `OPTIONS` | `/ezd_statistics/contingent_and_personal_statistics/send_test_mail` | `optionsEzdStatisticsContingentAndPersonalStatisticsSendTestMail` |
| `GET` | `/ezd_statistics/send_mail` | `getEzdStatisticsSendMail` |
| `POST` | `/ezd_statistics/send_mail` | `postEzdStatisticsSendMail` |
| `PUT` | `/ezd_statistics/send_mail` | `putEzdStatisticsSendMail` |
| `PATCH` | `/ezd_statistics/send_mail` | `patchEzdStatisticsSendMail` |
| `DELETE` | `/ezd_statistics/send_mail` | `deleteEzdStatisticsSendMail` |
| `HEAD` | `/ezd_statistics/send_mail` | `headEzdStatisticsSendMail` |
| `OPTIONS` | `/ezd_statistics/send_mail` | `optionsEzdStatisticsSendMail` |
| `GET` | `/ezd_statistics/send_test_mail` | `getEzdStatisticsSendTestMail` |
| `POST` | `/ezd_statistics/send_test_mail` | `postEzdStatisticsSendTestMail` |
| `PUT` | `/ezd_statistics/send_test_mail` | `putEzdStatisticsSendTestMail` |
| `PATCH` | `/ezd_statistics/send_test_mail` | `patchEzdStatisticsSendTestMail` |
| `DELETE` | `/ezd_statistics/send_test_mail` | `deleteEzdStatisticsSendTestMail` |
| `HEAD` | `/ezd_statistics/send_test_mail` | `headEzdStatisticsSendTestMail` |
| `OPTIONS` | `/ezd_statistics/send_test_mail` | `optionsEzdStatisticsSendTestMail` |
| `GET` | `/final_attestation_sheets/semester/xlsx` | `getFinalAttestationSheetsSemesterXlsx` |
| `GET` | `/final_attestation_sheets/xlsx` | `getFinalAttestationSheetsXlsx` |
| `GET` | `/final_marks/json` | `getFinalMarksJson` |
| `GET` | `/final_marks/xlsx` | `getFinalMarksXlsx` |
| `GET` | `/final_marks/xlsx/info` | `getFinalMarksXlsxInfo` |
| `GET` | `/frdo_report/xlsx` | `getFrdoReportXlsx` |
| `GET` | `/gia_protocol/docx` | `getGiaProtocolDocx` |
| `GET` | `/homeworks/xlsx` | `getHomeworksXlsx` |
| `GET` | `/homeworks_unfulfilled/xlsx` | `getHomeworksUnfulfilledXlsx` |
| `GET` | `/implementation_curriculum/json` | `getImplementationCurriculumJson` |
| `GET` | `/implementation_curriculum/xlsx` | `getImplementationCurriculumXlsx` |
| `GET` | `/journal_check/json` | `getJournalCheckJson` |
| `GET` | `/journal_check/xlsx` | `getJournalCheckXlsx` |
| `GET` | `/journals/for_class` | `getJournalsForClass` |
| `GET` | `/journals/for_group` | `getJournalsForGroup` |
| `GET` | `/journals/gen_for_schools` | `getJournalsGenForSchools` |
| `GET` | `/lesson_plans/xlsx` | `getLessonPlansXlsx` |
| `GET` | `/lesson_programs/xlsx` | `getLessonProgramsXlsx` |
| `GET` | `/logs/xlsx` | `getLogsXlsx` |
| `GET` | `/mark_statement/xlsx` | `getMarkStatementXlsx` |
| `GET` | `/medal_commission_sheet` | `getMedalCommissionSheet` |
| `GET` | `/medal_commission_sheet/generation` | `getMedalCommissionSheetGeneration` |
| `GET` | `/medal_of_honor/generation` | `getMedalOfHonorGeneration` |
| `GET` | `/medal_of_honor/json` | `getMedalOfHonorJson` |
| `GET` | `/medal_of_honor/xlsx` | `getMedalOfHonorXlsx` |
| `GET` | `/missing/by_class_level/json` | `getMissingByClassLevelJson` |
| `GET` | `/missing/by_class_level/xlsx` | `getMissingByClassLevelXlsx` |
| `GET` | `/missing/by_class_unit/json` | `getMissingByClassUnitJson` |
| `GET` | `/missing/by_class_unit/xlsx` | `getMissingByClassUnitXlsx` |
| `GET` | `/missing/by_date/json` | `getMissingByDateJson` |
| `GET` | `/missing/by_date/xlsx` | `getMissingByDateXlsx` |
| `GET` | `/missing/by_student/json` | `getMissingByStudentJson` |
| `GET` | `/missing/by_student/xlsx` | `getMissingByStudentXlsx` |
| `GET` | `/new_progress/json` | `getNewProgressJson` |
| `GET` | `/olympiads/json` | `getOlympiadsJson` |
| `GET` | `/olympiads/xlsx` | `getOlympiadsXlsx` |
| `GET` | `/periods_filter` | `getPeriodsFilter` |
| `POST` | `/periods_filter` | `postPeriodsFilter` |
| `PUT` | `/periods_filter` | `putPeriodsFilter` |
| `PATCH` | `/periods_filter` | `patchPeriodsFilter` |
| `DELETE` | `/periods_filter` | `deletePeriodsFilter` |
| `HEAD` | `/periods_filter` | `headPeriodsFilter` |
| `OPTIONS` | `/periods_filter` | `optionsPeriodsFilter` |
| `GET` | `/periods_schedules_reports/xlsx` | `getPeriodsSchedulesReportsXlsx` |
| `GET` | `/preschool_present/json` | `getPreschoolPresentJson` |
| `GET` | `/preschool_present/xlsx` | `getPreschoolPresentXlsx` |
| `GET` | `/progress/json` | `getProgressJson` |
| `GET` | `/progress/xlsx` | `getProgressXlsx` |
| `POST` | `/progress_school/download/json` | `postProgressSchoolDownloadJson` |
| `POST` | `/progress_school/json` | `postProgressSchoolJson` |
| `POST` | `/progress_school/periods` | `postProgressSchoolPeriods` |
| `GET` | `/quality/json` | `getQualityJson` |
| `GET` | `/quality/xlsx` | `getQualityXlsx` |
| `GET` | `/reliable_school/change_marks` | `getReliableSchoolChangeMarks` |
| `GET` | `/reliable_school/change_marks/{p1}` | `getReliableSchoolChangeMarksById` |
| `GET` | `/reliable_school/schedule_change/json` | `getReliableSchoolScheduleChangeJson` |
| `GET` | `/reliable_school/schedule_count/json` | `getReliableSchoolScheduleCountJson` |
| `GET` | `/reliable_school/study_periods/json` | `getReliableSchoolStudyPeriodsJson` |
| `GET` | `/replacement/xlsx` | `getReplacementXlsx` |
| `GET` | `/report_offices_city/xlsx` | `getReportOfficesCityXlsx` |
| `GET` | `/report_offices_school/xlsx` | `getReportOfficesSchoolXlsx` |
| `GET` | `/requires_decisions/event_tem` | `getRequiresDecisionsEventTem` |
| `POST` | `/requires_decisions/event_tem` | `postRequiresDecisionsEventTem` |
| `PUT` | `/requires_decisions/event_tem` | `putRequiresDecisionsEventTem` |
| `PATCH` | `/requires_decisions/event_tem` | `patchRequiresDecisionsEventTem` |
| `DELETE` | `/requires_decisions/event_tem` | `deleteRequiresDecisionsEventTem` |
| `HEAD` | `/requires_decisions/event_tem` | `headRequiresDecisionsEventTem` |
| `OPTIONS` | `/requires_decisions/event_tem` | `optionsRequiresDecisionsEventTem` |
| `GET` | `/requires_decisions/group_without_final_marks` | `getRequiresDecisionsGroupWithoutFinalMarks` |
| `POST` | `/requires_decisions/group_without_final_marks` | `postRequiresDecisionsGroupWithoutFinalMarks` |
| `PUT` | `/requires_decisions/group_without_final_marks` | `putRequiresDecisionsGroupWithoutFinalMarks` |
| `PATCH` | `/requires_decisions/group_without_final_marks` | `patchRequiresDecisionsGroupWithoutFinalMarks` |
| `DELETE` | `/requires_decisions/group_without_final_marks` | `deleteRequiresDecisionsGroupWithoutFinalMarks` |
| `HEAD` | `/requires_decisions/group_without_final_marks` | `headRequiresDecisionsGroupWithoutFinalMarks` |
| `OPTIONS` | `/requires_decisions/group_without_final_marks` | `optionsRequiresDecisionsGroupWithoutFinalMarks` |
| `GET` | `/requires_decisions/undistributed_lessons` | `getRequiresDecisionsUndistributedLessons` |
| `POST` | `/requires_decisions/undistributed_lessons` | `postRequiresDecisionsUndistributedLessons` |
| `PUT` | `/requires_decisions/undistributed_lessons` | `putRequiresDecisionsUndistributedLessons` |
| `PATCH` | `/requires_decisions/undistributed_lessons` | `patchRequiresDecisionsUndistributedLessons` |
| `DELETE` | `/requires_decisions/undistributed_lessons` | `deleteRequiresDecisionsUndistributedLessons` |
| `HEAD` | `/requires_decisions/undistributed_lessons` | `headRequiresDecisionsUndistributedLessons` |
| `OPTIONS` | `/requires_decisions/undistributed_lessons` | `optionsRequiresDecisionsUndistributedLessons` |
| `GET` | `/schedules/rooms/xlsx` | `getSchedulesRoomsXlsx` |
| `GET` | `/schedules/several_teachers/xlsx` | `getSchedulesSeveralTeachersXlsx` |
| `GET` | `/schedules/students/xlsx` | `getSchedulesStudentsXlsx` |
| `GET` | `/schedules/teacher/xlsx` | `getSchedulesTeacherXlsx` |
| `GET` | `/schedules/xlsx` | `getSchedulesXlsx` |
| `GET` | `/student_journal/pdf` | `getStudentJournalPdf` |
| `GET` | `/students/xlsx` | `getStudentsXlsx` |
| `GET` | `/students_parents_list/xlsx` | `getStudentsParentsListXlsx` |
| `GET` | `/study_plan_full/pdf` | `getStudyPlanFullPdf` |
| `GET` | `/study_plan_full/xlsx` | `getStudyPlanFullXlsx` |
| `GET` | `/study_plan_full/xlsx/info` | `getStudyPlanFullXlsxInfo` |
| `GET` | `/study_plan_full/zip` | `getStudyPlanFullZip` |
| `POST` | `/study_plan_full/zip` | `postStudyPlanFullZip` |
| `PUT` | `/study_plan_full/zip` | `putStudyPlanFullZip` |
| `PATCH` | `/study_plan_full/zip` | `patchStudyPlanFullZip` |
| `DELETE` | `/study_plan_full/zip` | `deleteStudyPlanFullZip` |
| `HEAD` | `/study_plan_full/zip` | `headStudyPlanFullZip` |
| `OPTIONS` | `/study_plan_full/zip` | `optionsStudyPlanFullZip` |
| `GET` | `/teacher/json` | `getTeacherJson` |
| `GET` | `/teacher/xlsx` | `getTeacherXlsx` |
| `GET` | `/teachers_ext/json` | `getTeachersExtJson` |
| `GET` | `/teachers_ext/pdf` | `getTeachersExtPdf` |
| `GET` | `/teachers_ext/xlsx` | `getTeachersExtXlsx` |
| `GET` | `/test_lessons/pdf` | `getTestLessonsPdf` |
| `GET` | `/test_lessons/xlsx` | `getTestLessonsXlsx` |
| `GET` | `/ttl_settings/json` | `getTtlSettingsJson` |
| `GET` | `/ttl_settings/truncate` | `getTtlSettingsTruncate` |
| `PUT` | `/ttl_settings/update` | `putTtlSettingsUpdate` |
| `GET` | `/user_activity/json` | `getUserActivityJson` |
| `GET` | `/user_activity/last_sign_in` | `getUserActivityLastSignIn` |
| `GET` | `/user_activity/xlsx` | `getUserActivityXlsx` |

## AttestationSpoApi

База `attestationPath` (СПО): `/api/profeducation/attestation/sheets/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/attestationFormSpo/assessmentSheetNames` | `getAttestationFormSpoAssessmentSheetNames` |
| `GET` | `/attestationFormSpo/{p1}` | `getAttestationFormSpoByAttestationFormId` |
| `GET` | `/sheets` | `getSheets` |
| `POST` | `/sheets` | `postSheets` |
| `GET` | `/sheets/{p1}` | `getSheetsByAttestationSheetId` |
| `PUT` | `/sheets/{p1}` | `putSheetsByAttestationSheetId` |
| `DELETE` | `/sheets/{p1}` | `deleteSheetsByAttestationSheetId` |

## AttestationV2SpoApi

База `attestationV2Path` (СПО): `/api/profeducation/attestation/sheets/v2`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/attestationFormSpo/assessmentSheetNames` | `getAttestationFormSpoAssessmentSheetNames` |
| `GET` | `/attestationFormSpo/{p1}` | `getAttestationFormSpoByAttestationFormId` |
| `GET` | `/examCommission` | `getExamCommission` |
| `POST` | `/examCommission` | `postExamCommission` |
| `GET` | `/examCommission/{p1}` | `getExamCommissionById` |
| `PUT` | `/examCommission/{p1}` | `putExamCommissionById` |
| `DELETE` | `/examCommission/{p1}` | `deleteExamCommissionById` |
| `GET` | `/examProtocol` | `getExamProtocol` |
| `GET` | `/examProtocol/{p1}` | `getExamProtocolById` |
| `PUT` | `/examProtocol/{p1}` | `putExamProtocolById` |
| `GET` | `/finalAttestationSheets/semester/{p1}` | `getFinalAttestationSheetsSemesterByClassUnitId` |
| `GET` | `/finalAttestationSheets/{p1}` | `getFinalAttestationSheetsByClassUnitId` |
| `GET` | `/giaMarks` | `getGiaMarks` |
| `POST` | `/giaMarks` | `postGiaMarks` |
| `GET` | `/giaMarks/{p1}` | `getGiaMarksById` |
| `PUT` | `/giaMarks/{p1}` | `putGiaMarksById` |
| `DELETE` | `/giaMarks/{p1}` | `deleteGiaMarksById` |
| `GET` | `/sheets` | `getSheets` |
| `POST` | `/sheets` | `postSheets` |
| `GET` | `/sheets/{p1}` | `getSheetsByAttestationSheetId` |
| `PUT` | `/sheets/{p1}` | `putSheetsByAttestationSheetId` |
| `DELETE` | `/sheets/{p1}` | `deleteSheetsByAttestationSheetId` |

## AeSpoApi

База `aeSpoPath` (СПО): **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/ae_activity_types` | `getAeActivityTypes` |
| `GET` | `/ae_activity_types/{p1}` | `getAeActivityTypesById` |
| `GET` | `/ae_attendance_days_meta_data` | `getAeAttendanceDaysMetaData` |
| `GET` | `/ae_attendance_notifications` | `getAeAttendanceNotifications` |
| `POST` | `/ae_attendance_notifications` | `postAeAttendanceNotifications` |
| `GET` | `/ae_attendance_notifications/{p1}` | `getAeAttendanceNotificationsById` |
| `PUT` | `/ae_attendance_notifications/{p1}` | `putAeAttendanceNotificationsById` |
| `DELETE` | `/ae_attendance_notifications/{p1}` | `deleteAeAttendanceNotificationsById` |
| `GET` | `/ae_attendances` | `getAeAttendances` |
| `POST` | `/ae_attendances` | `postAeAttendances` |
| `GET` | `/ae_attendances/{p1}` | `getAeAttendancesById` |
| `PUT` | `/ae_attendances/{p1}` | `putAeAttendancesById` |
| `DELETE` | `/ae_attendances/{p1}` | `deleteAeAttendancesById` |
| `GET` | `/ae_attestation_period_schedules` | `getAeAttestationPeriodSchedules` |
| `POST` | `/ae_attestation_period_schedules` | `postAeAttestationPeriodSchedules` |
| `POST` | `/ae_attestation_period_schedules/create_with_periods` | `postAeAttestationPeriodSchedulesCreateWithPeriods` |
| `GET` | `/ae_attestation_period_schedules/{p1}` | `getAeAttestationPeriodSchedulesById` |
| `PUT` | `/ae_attestation_period_schedules/{p1}` | `putAeAttestationPeriodSchedulesById` |
| `DELETE` | `/ae_attestation_period_schedules/{p1}` | `deleteAeAttestationPeriodSchedulesById` |
| `GET` | `/ae_attestation_periods` | `getAeAttestationPeriods` |
| `POST` | `/ae_attestation_periods` | `postAeAttestationPeriods` |
| `GET` | `/ae_attestation_periods/{p1}` | `getAeAttestationPeriodsById` |
| `PUT` | `/ae_attestation_periods/{p1}` | `putAeAttestationPeriodsById` |
| `DELETE` | `/ae_attestation_periods/{p1}` | `deleteAeAttestationPeriodsById` |
| `GET` | `/ae_child_association` | `getAeChildAssociation` |
| `POST` | `/ae_child_association` | `postAeChildAssociation` |
| `GET` | `/ae_child_association/{p1}` | `getAeChildAssociationById` |
| `PUT` | `/ae_child_association/{p1}` | `putAeChildAssociationById` |
| `DELETE` | `/ae_child_association/{p1}` | `deleteAeChildAssociationById` |
| `GET` | `/ae_control_form_kit_templates` | `getAeControlFormKitTemplates` |
| `POST` | `/ae_control_form_kit_templates` | `postAeControlFormKitTemplates` |
| `GET` | `/ae_control_form_kit_templates/{p1}` | `getAeControlFormKitTemplatesById` |
| `PUT` | `/ae_control_form_kit_templates/{p1}` | `putAeControlFormKitTemplatesById` |
| `DELETE` | `/ae_control_form_kit_templates/{p1}` | `deleteAeControlFormKitTemplatesById` |
| `GET` | `/ae_control_forms` | `getAeControlForms` |
| `POST` | `/ae_control_forms` | `postAeControlForms` |
| `GET` | `/ae_control_forms/{p1}` | `getAeControlFormsById` |
| `PUT` | `/ae_control_forms/{p1}` | `putAeControlFormsById` |
| `DELETE` | `/ae_control_forms/{p1}` | `deleteAeControlFormsById` |
| `GET` | `/ae_course_calendar_plans` | `getAeCourseCalendarPlans` |
| `POST` | `/ae_course_calendar_plans` | `postAeCourseCalendarPlans` |
| `POST` | `/ae_course_calendar_plans/fix` | `postAeCourseCalendarPlansFix` |
| `GET` | `/ae_course_calendar_plans/{p1}` | `getAeCourseCalendarPlansById` |
| `DELETE` | `/ae_course_calendar_plans/{p1}` | `deleteAeCourseCalendarPlansById` |
| `POST` | `/ae_course_calendar_plans/{p1}/finish` | `postAeCourseCalendarPlansByIdFinish` |
| `POST` | `/ae_course_calendar_plans/{p1}/recalc` | `postAeCourseCalendarPlansByIdRecalc` |
| `GET` | `/ae_course_lesson_plan` | `getAeCourseLessonPlan` |
| `POST` | `/ae_course_lesson_plan` | `postAeCourseLessonPlan` |
| `PUT` | `/ae_course_lesson_plan/lessons/{p1}` | `putAeCourseLessonPlanLessonsById` |
| `GET` | `/ae_course_lesson_plan/{p1}` | `getAeCourseLessonPlanById` |
| `PUT` | `/ae_course_lesson_plan/{p1}` | `putAeCourseLessonPlanById` |
| `DELETE` | `/ae_course_lesson_plan/{p1}` | `deleteAeCourseLessonPlanById` |
| `POST` | `/ae_course_lesson_plan/{p1}/parse` | `postAeCourseLessonPlanByIdParse` |
| `GET` | `/ae_education_durations` | `getAeEducationDurations` |
| `GET` | `/ae_education_levels` | `getAeEducationLevels` |
| `GET` | `/ae_education_levels/{p1}` | `getAeEducationLevelsById` |
| `GET` | `/ae_fake_groups` | `getAeFakeGroups` |
| `POST` | `/ae_fake_groups` | `postAeFakeGroups` |
| `GET` | `/ae_fake_groups/{p1}` | `getAeFakeGroupsById` |
| `PUT` | `/ae_fake_groups/{p1}` | `putAeFakeGroupsById` |
| `DELETE` | `/ae_fake_groups/{p1}` | `deleteAeFakeGroupsById` |
| `GET` | `/ae_fields` | `getAeFields` |
| `GET` | `/ae_final_marks` | `getAeFinalMarks` |
| `POST` | `/ae_final_marks` | `postAeFinalMarks` |
| `GET` | `/ae_final_marks/{p1}` | `getAeFinalMarksById` |
| `PUT` | `/ae_final_marks/{p1}` | `putAeFinalMarksById` |
| `DELETE` | `/ae_final_marks/{p1}` | `deleteAeFinalMarksById` |
| `GET` | `/ae_groups` | `getAeGroups` |
| `PUT` | `/ae_groups/sync_schedule` | `putAeGroupsSyncSchedule` |
| `GET` | `/ae_groups/{p1}` | `getAeGroupsById` |
| `PUT` | `/ae_groups/{p1}` | `putAeGroupsById` |
| `GET` | `/ae_homework_changelogs` | `getAeHomeworkChangelogs` |
| `GET` | `/ae_homeworks` | `getAeHomeworks` |
| `POST` | `/ae_homeworks` | `postAeHomeworks` |
| `GET` | `/ae_homeworks/{p1}` | `getAeHomeworksById` |
| `PUT` | `/ae_homeworks/{p1}` | `putAeHomeworksById` |
| `DELETE` | `/ae_homeworks/{p1}` | `deleteAeHomeworksById` |
| `DELETE` | `/ae_homeworks/{p1}/forever` | `deleteAeHomeworksByIdForever` |
| `GET` | `/ae_homeworks/{p1}/restore` | `getAeHomeworksByIdRestore` |
| `POST` | `/ae_leave_group_notifications` | `postAeLeaveGroupNotifications` |
| `GET` | `/ae_lesson_item_evaluations` | `getAeLessonItemEvaluations` |
| `POST` | `/ae_lesson_item_evaluations` | `postAeLessonItemEvaluations` |
| `GET` | `/ae_lesson_plans` | `getAeLessonPlans` |
| `POST` | `/ae_lesson_plans` | `postAeLessonPlans` |
| `GET` | `/ae_lesson_plans/{p1}` | `getAeLessonPlansById` |
| `PUT` | `/ae_lesson_plans/{p1}` | `putAeLessonPlansById` |
| `DELETE` | `/ae_lesson_plans/{p1}` | `deleteAeLessonPlansById` |
| `GET` | `/ae_lessons` | `getAeLessons` |
| `POST` | `/ae_lessons` | `postAeLessons` |
| `GET` | `/ae_lessons/{p1}` | `getAeLessonsById` |
| `PUT` | `/ae_lessons/{p1}` | `putAeLessonsById` |
| `DELETE` | `/ae_lessons/{p1}` | `deleteAeLessonsById` |
| `GET` | `/ae_marks` | `getAeMarks` |
| `POST` | `/ae_marks` | `postAeMarks` |
| `GET` | `/ae_marks/{p1}` | `getAeMarksById` |
| `PUT` | `/ae_marks/{p1}` | `putAeMarksById` |
| `DELETE` | `/ae_marks/{p1}` | `deleteAeMarksById` |
| `GET` | `/ae_marks/{p1}/restore` | `getAeMarksByIdRestore` |
| `GET` | `/ae_parallel_curricula` | `getAeParallelCurricula` |
| `POST` | `/ae_parallel_curricula` | `postAeParallelCurricula` |
| `GET` | `/ae_parallel_curricula/{p1}` | `getAeParallelCurriculaById` |
| `PUT` | `/ae_parallel_curricula/{p1}` | `putAeParallelCurriculaById` |
| `DELETE` | `/ae_parallel_curricula/{p1}` | `deleteAeParallelCurriculaById` |
| `GET` | `/ae_period_schedules` | `getAePeriodSchedules` |
| `POST` | `/ae_period_schedules` | `postAePeriodSchedules` |
| `GET` | `/ae_period_schedules/{p1}` | `getAePeriodSchedulesById` |
| `PUT` | `/ae_period_schedules/{p1}` | `putAePeriodSchedulesById` |
| `DELETE` | `/ae_period_schedules/{p1}` | `deleteAePeriodSchedulesById` |
| `POST` | `/ae_period_schedules/{p1}/ae_periods` | `postAePeriodSchedulesByIdAePeriods` |
| `PUT` | `/ae_period_schedules/{p1}/ae_periods/{p2}` | `putAePeriodSchedulesByIdAePeriodsByAePeriodId` |
| `DELETE` | `/ae_period_schedules/{p1}/ae_periods/{p2}` | `deleteAePeriodSchedulesByIdAePeriodsByAePeriodId` |
| `POST` | `/ae_period_schedules/{p1}/copy` | `postAePeriodSchedulesByIdCopy` |
| `GET` | `/ae_periods` | `getAePeriods` |
| `GET` | `/ae_periods/{p1}` | `getAePeriodsById` |
| `GET` | `/ae_planned_weekly_load` | `getAePlannedWeeklyLoad` |
| `GET` | `/ae_profiles` | `getAeProfiles` |
| `GET` | `/ae_profiles/{p1}` | `getAeProfilesById` |
| `GET` | `/ae_programs` | `getAePrograms` |
| `POST` | `/ae_programs` | `postAePrograms` |
| `GET` | `/ae_programs/{p1}` | `getAeProgramsById` |
| `PUT` | `/ae_programs/{p1}` | `putAeProgramsById` |
| `DELETE` | `/ae_programs/{p1}` | `deleteAeProgramsById` |
| `GET` | `/ae_schedule_item_comments` | `getAeScheduleItemComments` |
| `POST` | `/ae_schedule_item_comments` | `postAeScheduleItemComments` |
| `GET` | `/ae_schedule_item_comments/{p1}` | `getAeScheduleItemCommentsById` |
| `PUT` | `/ae_schedule_item_comments/{p1}` | `putAeScheduleItemCommentsById` |
| `DELETE` | `/ae_schedule_item_comments/{p1}` | `deleteAeScheduleItemCommentsById` |
| `GET` | `/ae_schedule_items` | `getAeScheduleItems` |
| `POST` | `/ae_schedule_items` | `postAeScheduleItems` |
| `GET` | `/ae_schedule_items/nearby` | `getAeScheduleItemsNearby` |
| `GET` | `/ae_schedule_items/{p1}` | `getAeScheduleItemsById` |
| `PUT` | `/ae_schedule_items/{p1}` | `putAeScheduleItemsById` |
| `DELETE` | `/ae_schedule_items/{p1}` | `deleteAeScheduleItemsById` |
| `GET` | `/ae_schedules` | `getAeSchedules` |
| `POST` | `/ae_schedules` | `postAeSchedules` |
| `GET` | `/ae_schedules/{p1}` | `getAeSchedulesById` |
| `PUT` | `/ae_schedules/{p1}` | `putAeSchedulesById` |
| `DELETE` | `/ae_schedules/{p1}` | `deleteAeSchedulesById` |
| `PUT` | `/ae_schedules/{p1}/copy` | `putAeSchedulesByIdCopy` |
| `GET` | `/ae_student_homeworks` | `getAeStudentHomeworks` |
| `GET` | `/ae_student_homeworks/{p1}` | `getAeStudentHomeworksById` |
| `PUT` | `/ae_student_homeworks/{p1}` | `putAeStudentHomeworksById` |
| `GET` | `/ae_subjects` | `getAeSubjects` |
| `GET` | `/ae_subjects/{p1}` | `getAeSubjectsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/profile_to_ae_groups` | `getProfileToAeGroups` |
| `PUT` | `/profile_to_ae_groups` | `putProfileToAeGroups` |

## EcSpoApi

База `ecSpoPath` (СПО): **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/ec_activity` | `getEcActivity` |
| `POST` | `/ec_activity` | `postEcActivity` |
| `GET` | `/ec_activity/{p1}` | `getEcActivityById` |
| `PUT` | `/ec_activity/{p1}` | `putEcActivityById` |
| `DELETE` | `/ec_activity/{p1}` | `deleteEcActivityById` |
| `POST` | `/ec_activity/{p1}/copy` | `postEcActivityByIdCopy` |
| `GET` | `/ec_activity_category` | `getEcActivityCategory` |
| `GET` | `/ec_attendance_days_meta_data` | `getEcAttendanceDaysMetaData` |
| `GET` | `/ec_attendance_notifications` | `getEcAttendanceNotifications` |
| `POST` | `/ec_attendance_notifications` | `postEcAttendanceNotifications` |
| `GET` | `/ec_attendance_notifications/{p1}` | `getEcAttendanceNotificationsById` |
| `PUT` | `/ec_attendance_notifications/{p1}` | `putEcAttendanceNotificationsById` |
| `DELETE` | `/ec_attendance_notifications/{p1}` | `deleteEcAttendanceNotificationsById` |
| `GET` | `/ec_attendances` | `getEcAttendances` |
| `POST` | `/ec_attendances` | `postEcAttendances` |
| `GET` | `/ec_attendances/{p1}` | `getEcAttendancesById` |
| `PUT` | `/ec_attendances/{p1}` | `putEcAttendancesById` |
| `DELETE` | `/ec_attendances/{p1}` | `deleteEcAttendancesById` |
| `GET` | `/ec_control_forms` | `getEcControlForms` |
| `POST` | `/ec_control_forms` | `postEcControlForms` |
| `GET` | `/ec_control_forms/{p1}` | `getEcControlFormsById` |
| `PUT` | `/ec_control_forms/{p1}` | `putEcControlFormsById` |
| `DELETE` | `/ec_control_forms/{p1}` | `deleteEcControlFormsById` |
| `GET` | `/ec_course_calendar_plan` | `getEcCourseCalendarPlan` |
| `POST` | `/ec_course_calendar_plan` | `postEcCourseCalendarPlan` |
| `GET` | `/ec_course_calendar_plan/{p1}` | `getEcCourseCalendarPlanById` |
| `DELETE` | `/ec_course_calendar_plan/{p1}` | `deleteEcCourseCalendarPlanById` |
| `POST` | `/ec_course_calendar_plan/{p1}/finish` | `postEcCourseCalendarPlanByIdFinish` |
| `POST` | `/ec_course_calendar_plan/{p1}/recalc` | `postEcCourseCalendarPlanByIdRecalc` |
| `GET` | `/ec_course_lesson_plan` | `getEcCourseLessonPlan` |
| `POST` | `/ec_course_lesson_plan` | `postEcCourseLessonPlan` |
| `GET` | `/ec_course_lesson_plan/{p1}` | `getEcCourseLessonPlanById` |
| `PUT` | `/ec_course_lesson_plan/{p1}` | `putEcCourseLessonPlanById` |
| `DELETE` | `/ec_course_lesson_plan/{p1}` | `deleteEcCourseLessonPlanById` |
| `POST` | `/ec_course_lesson_plan/{p1}/parse` | `postEcCourseLessonPlanByIdParse` |
| `GET` | `/ec_fields` | `getEcFields` |
| `GET` | `/ec_forms` | `getEcForms` |
| `POST` | `/ec_forms` | `postEcForms` |
| `POST` | `/ec_forms/list` | `postEcFormsList` |
| `PUT` | `/ec_forms/list` | `putEcFormsList` |
| `GET` | `/ec_forms/{p1}` | `getEcFormsById` |
| `PUT` | `/ec_forms/{p1}` | `putEcFormsById` |
| `DELETE` | `/ec_forms/{p1}` | `deleteEcFormsById` |
| `GET` | `/ec_group_student` | `getEcGroupStudent` |
| `POST` | `/ec_group_student` | `postEcGroupStudent` |
| `PUT` | `/ec_group_student/{p1}` | `putEcGroupStudentById` |
| `DELETE` | `/ec_group_student/{p1}` | `deleteEcGroupStudentById` |
| `GET` | `/ec_groups` | `getEcGroups` |
| `POST` | `/ec_groups` | `postEcGroups` |
| `POST` | `/ec_groups/list` | `postEcGroupsList` |
| `GET` | `/ec_groups/{p1}` | `getEcGroupsById` |
| `PUT` | `/ec_groups/{p1}` | `putEcGroupsById` |
| `DELETE` | `/ec_groups/{p1}` | `deleteEcGroupsById` |
| `GET` | `/ec_homework_changelogs` | `getEcHomeworkChangelogs` |
| `GET` | `/ec_homework_entries` | `getEcHomeworkEntries` |
| `POST` | `/ec_homework_entries` | `postEcHomeworkEntries` |
| `GET` | `/ec_homework_entries/{p1}` | `getEcHomeworkEntriesById` |
| `PUT` | `/ec_homework_entries/{p1}` | `putEcHomeworkEntriesById` |
| `DELETE` | `/ec_homework_entries/{p1}` | `deleteEcHomeworkEntriesById` |
| `GET` | `/ec_homeworks` | `getEcHomeworks` |
| `POST` | `/ec_homeworks` | `postEcHomeworks` |
| `GET` | `/ec_homeworks/{p1}` | `getEcHomeworksById` |
| `PUT` | `/ec_homeworks/{p1}` | `putEcHomeworksById` |
| `DELETE` | `/ec_homeworks/{p1}` | `deleteEcHomeworksById` |
| `DELETE` | `/ec_homeworks/{p1}/forever` | `deleteEcHomeworksByIdForever` |
| `GET` | `/ec_homeworks/{p1}/restore` | `getEcHomeworksByIdRestore` |
| `GET` | `/ec_lesson_comments` | `getEcLessonComments` |
| `POST` | `/ec_lesson_comments` | `postEcLessonComments` |
| `GET` | `/ec_lesson_comments/{p1}` | `getEcLessonCommentsById` |
| `PUT` | `/ec_lesson_comments/{p1}` | `putEcLessonCommentsById` |
| `DELETE` | `/ec_lesson_comments/{p1}` | `deleteEcLessonCommentsById` |
| `GET` | `/ec_marks` | `getEcMarks` |
| `POST` | `/ec_marks` | `postEcMarks` |
| `GET` | `/ec_marks/{p1}` | `getEcMarksById` |
| `PUT` | `/ec_marks/{p1}` | `putEcMarksById` |
| `DELETE` | `/ec_marks/{p1}` | `deleteEcMarksById` |
| `GET` | `/ec_marks/{p1}/restore` | `getEcMarksByIdRestore` |
| `GET` | `/ec_parallel_curricula` | `getEcParallelCurricula` |
| `POST` | `/ec_parallel_curricula` | `postEcParallelCurricula` |
| `GET` | `/ec_parallel_curricula/{p1}` | `getEcParallelCurriculaById` |
| `PUT` | `/ec_parallel_curricula/{p1}` | `putEcParallelCurriculaById` |
| `DELETE` | `/ec_parallel_curricula/{p1}` | `deleteEcParallelCurriculaById` |
| `GET` | `/ec_schedule_items` | `getEcScheduleItems` |
| `POST` | `/ec_schedule_items` | `postEcScheduleItems` |
| `GET` | `/ec_schedule_items/nearby` | `getEcScheduleItemsNearby` |
| `GET` | `/ec_schedule_items/{p1}` | `getEcScheduleItemsById` |
| `PUT` | `/ec_schedule_items/{p1}` | `putEcScheduleItemsById` |
| `DELETE` | `/ec_schedule_items/{p1}` | `deleteEcScheduleItemsById` |
| `GET` | `/ec_schedules` | `getEcSchedules` |
| `POST` | `/ec_schedules` | `postEcSchedules` |
| `GET` | `/ec_schedules/get_planned_weekly_load` | `getEcSchedulesGetPlannedWeeklyLoad` |
| `GET` | `/ec_schedules/{p1}` | `getEcSchedulesById` |
| `PUT` | `/ec_schedules/{p1}` | `putEcSchedulesById` |
| `DELETE` | `/ec_schedules/{p1}` | `deleteEcSchedulesById` |
| `PUT` | `/ec_schedules/{p1}/copy` | `putEcSchedulesByIdCopy` |
| `GET` | `/ec_student_homeworks` | `getEcStudentHomeworks` |
| `GET` | `/ec_student_homeworks/{p1}` | `getEcStudentHomeworksById` |
| `PUT` | `/ec_student_homeworks/{p1}` | `putEcStudentHomeworksById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |

## OrganizerSpoApi

База `organizerSpoPath` (СПО): **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/documents/{p1}` | `getDocumentsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/events` | `getEvents` |
| `POST` | `/events` | `postEvents` |
| `GET` | `/events/count` | `getEventsCount` |
| `GET` | `/events/{p1}` | `getEventsById` |
| `PUT` | `/events/{p1}` | `putEventsById` |
| `DELETE` | `/events/{p1}` | `deleteEventsById` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |

## CoreApi

База `corePath` (школьная ветка): `/api/ej/core/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/academic_debt_attempt` | `postAcademicDebtAttempt` |
| `GET` | `/academic_debt_attempt/{p1}` | `getAcademicDebtAttemptByAcademicDebtAttemptId` |
| `POST` | `/academic_debt_documents` | `postAcademicDebtDocuments` |
| `GET` | `/academic_debt_documents/{p1}` | `getAcademicDebtDocumentsByAcademicDebtDocumentId` |
| `GET` | `/academic_debts` | `getAcademicDebts` |
| `PUT` | `/academic_debts/{p1}` | `putAcademicDebtsByAcademicDebtId` |
| `GET` | `/academic_years` | `getAcademicYears` |
| `GET` | `/academic_years/check_date` | `getAcademicYearsCheckDate` |
| `GET` | `/academic_years/{p1}` | `getAcademicYearsByAcademicYearId` |
| `GET` | `/achievements` | `getAchievements` |
| `POST` | `/achievements` | `postAchievements` |
| `GET` | `/achievements/{p1}` | `getAchievementsByAchievementId` |
| `PUT` | `/achievements/{p1}` | `putAchievementsByAchievementId` |
| `DELETE` | `/achievements/{p1}` | `deleteAchievementsByAchievementId` |
| `GET` | `/approved_controllable_items` | `getApprovedControllableItems` |
| `POST` | `/approved_controllable_items` | `postApprovedControllableItems` |
| `GET` | `/approved_controllable_items/{p1}` | `getApprovedControllableItemsByApprovedControllableItemId` |
| `DELETE` | `/approved_controllable_items/{p1}` | `deleteApprovedControllableItemsByApprovedControllableItemId` |
| `GET` | `/attachments` | `getAttachments` |
| `POST` | `/attachments` | `postAttachments` |
| `DELETE` | `/attachments/{p1}` | `deleteAttachmentsByAttachmentId` |
| `GET` | `/attendance_days_meta_data` | `getAttendanceDaysMetaData` |
| `GET` | `/attendance_notifications` | `getAttendanceNotifications` |
| `POST` | `/attendance_notifications` | `postAttendanceNotifications` |
| `PUT` | `/attendance_notifications` | `putAttendanceNotifications` |
| `POST` | `/attendance_notifications/period` | `postAttendanceNotificationsPeriod` |
| `GET` | `/attendance_notifications/{p1}` | `getAttendanceNotificationsByAttendanceNotificationId` |
| `DELETE` | `/attendance_notifications/{p1}` | `deleteAttendanceNotificationsByAttendanceNotificationId` |
| `GET` | `/attendances` | `getAttendances` |
| `POST` | `/attendances` | `postAttendances` |
| `GET` | `/attendances/first_lesson/{p1}` | `getAttendancesFirstLessonByOrganizationId` |
| `POST` | `/attendances/period` | `postAttendancesPeriod` |
| `GET` | `/attendances/{p1}` | `getAttendancesByAttendanceId` |
| `PUT` | `/attendances/{p1}` | `putAttendancesByAttendanceId` |
| `DELETE` | `/attendances/{p1}` | `deleteAttendancesByAttendanceId` |
| `GET` | `/attendances_students` | `getAttendancesStudents` |
| `GET` | `/attestation/subjects` | `getAttestationSubjects` |
| `POST` | `/attestation/subjects` | `postAttestationSubjects` |
| `GET` | `/attestation/subjects/{p1}` | `getAttestationSubjectsByAttestationSubjectId` |
| `PUT` | `/attestation/subjects/{p1}` | `putAttestationSubjectsByAttestationSubjectId` |
| `DELETE` | `/attestation/subjects/{p1}` | `deleteAttestationSubjectsByAttestationSubjectId` |
| `GET` | `/attestation_duplicate` | `getAttestationDuplicate` |
| `POST` | `/attestation_duplicate` | `postAttestationDuplicate` |
| `GET` | `/attestation_duplicate/{p1}` | `getAttestationDuplicateByAttestationDuplicateId` |
| `PUT` | `/attestation_duplicate/{p1}` | `putAttestationDuplicateByAttestationDuplicateId` |
| `DELETE` | `/attestation_duplicate/{p1}` | `deleteAttestationDuplicateByAttestationDuplicateId` |
| `GET` | `/attestation_duplicate_reasons` | `getAttestationDuplicateReasons` |
| `GET` | `/attestation_duplicate_reasons/{p1}` | `getAttestationDuplicateReasonsByAttestationDuplicateReasonId` |
| `GET` | `/attestation_numbers` | `getAttestationNumbers` |
| `POST` | `/attestation_numbers` | `postAttestationNumbers` |
| `POST` | `/attestation_numbers/registration_numbers` | `postAttestationNumbersRegistrationNumbers` |
| `GET` | `/attestation_numbers/{p1}` | `getAttestationNumbersByAttestationNumberId` |
| `PUT` | `/attestation_numbers/{p1}` | `putAttestationNumbersByAttestationNumberId` |
| `DELETE` | `/attestation_numbers/{p1}` | `deleteAttestationNumbersByAttestationNumberId` |
| `GET` | `/attestation_periods` | `getAttestationPeriods` |
| `POST` | `/attestation_periods` | `postAttestationPeriods` |
| `GET` | `/attestation_periods/{p1}` | `getAttestationPeriodsByAttestationPeriodId` |
| `PUT` | `/attestation_periods/{p1}` | `putAttestationPeriodsByAttestationPeriodId` |
| `DELETE` | `/attestation_periods/{p1}` | `deleteAttestationPeriodsByAttestationPeriodId` |
| `GET` | `/attestation_periods_schedules` | `getAttestationPeriodsSchedules` |
| `POST` | `/attestation_periods_schedules` | `postAttestationPeriodsSchedules` |
| `GET` | `/attestation_periods_schedules/{p1}` | `getAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `PUT` | `/attestation_periods_schedules/{p1}` | `putAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `DELETE` | `/attestation_periods_schedules/{p1}` | `deleteAttestationPeriodsSchedulesByAttestationPeriodsScheduleId` |
| `POST` | `/attestation_print` | `postAttestationPrint` |
| `PUT` | `/attestation_print` | `putAttestationPrint` |
| `GET` | `/attestation_subject_lists` | `getAttestationSubjectLists` |
| `POST` | `/attestation_subject_lists` | `postAttestationSubjectLists` |
| `GET` | `/attestation_subject_lists/{p1}` | `getAttestationSubjectListsByAttestationSubjectListId` |
| `POST` | `/attestation_subject_lists/{p1}` | `postAttestationSubjectListsByCount` |
| `PUT` | `/attestation_subject_lists/{p1}` | `putAttestationSubjectListsByAttestationSubjectListId` |
| `DELETE` | `/attestation_subject_lists/{p1}` | `deleteAttestationSubjectListsByAttestationSubjectListId` |
| `POST` | `/attestation_subject_lists/{p1}/copy` | `postAttestationSubjectListsByAttestationSubjectListIdCopy` |
| `GET` | `/auto_criteria` | `getAutoCriteria` |
| `GET` | `/average_final_marks/attestation` | `getAverageFinalMarksAttestation` |
| `GET` | `/average_final_marks/attestation/by_student` | `getAverageFinalMarksAttestationByStudent` |
| `GET` | `/average_final_marks/year` | `getAverageFinalMarksYear` |
| `GET` | `/average_final_marks/year/by_student` | `getAverageFinalMarksYearByStudent` |
| `GET` | `/average_marks` | `getAverageMarks` |
| `GET` | `/average_marks_attestation_period` | `getAverageMarksAttestationPeriod` |
| `GET` | `/average_marks_overall` | `getAverageMarksOverall` |
| `GET` | `/average_marks_period` | `getAverageMarksPeriod` |
| `GET` | `/average_marks_rounded` | `getAverageMarksRounded` |
| `GET` | `/average_marks_rounded/by_student` | `getAverageMarksRoundedByStudent` |
| `GET` | `/average_marks_theme_overall` | `getAverageMarksThemeOverall` |
| `GET` | `/average_marks_year` | `getAverageMarksYear` |
| `GET` | `/aware_journals` | `getAwareJournals` |
| `POST` | `/aware_journals` | `postAwareJournals` |
| `GET` | `/aware_journals/{p1}` | `getAwareJournalsByAwareJournalId` |
| `PUT` | `/aware_journals/{p1}` | `putAwareJournalsByAwareJournalId` |
| `DELETE` | `/aware_journals/{p1}` | `deleteAwareJournalsByAwareJournalId` |
| `GET` | `/banners` | `getBanners` |
| `POST` | `/banners` | `postBanners` |
| `GET` | `/banners/{p1}` | `getBannersByBannerId` |
| `PUT` | `/banners/{p1}` | `putBannersByBannerId` |
| `DELETE` | `/banners/{p1}` | `deleteBannersByBannerId` |
| `GET` | `/bells_timetable_assignments` | `getBellsTimetableAssignments` |
| `POST` | `/bells_timetable_assignments` | `postBellsTimetableAssignments` |
| `GET` | `/bells_timetable_assignments/{p1}` | `getBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `PUT` | `/bells_timetable_assignments/{p1}` | `putBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `DELETE` | `/bells_timetable_assignments/{p1}` | `deleteBellsTimetableAssignmentsByBellsTimetableAssignmentId` |
| `GET` | `/bells_timetables` | `getBellsTimetables` |
| `POST` | `/bells_timetables` | `postBellsTimetables` |
| `GET` | `/bells_timetables/{p1}` | `getBellsTimetablesByBellsTimetableId` |
| `PUT` | `/bells_timetables/{p1}` | `putBellsTimetablesByBellsTimetableId` |
| `DELETE` | `/bells_timetables/{p1}` | `deleteBellsTimetablesByBellsTimetableId` |
| `GET` | `/buildings` | `getBuildings` |
| `POST` | `/buildings` | `postBuildings` |
| `GET` | `/buildings/building_classes` | `getBuildingsBuildingClasses` |
| `GET` | `/buildings/{p1}` | `getBuildingsByBuildingId` |
| `PUT` | `/buildings/{p1}` | `putBuildingsByBuildingId` |
| `DELETE` | `/buildings/{p1}` | `deleteBuildingsByBuildingId` |
| `GET` | `/calendar_transpositions` | `getCalendarTranspositions` |
| `POST` | `/calendar_transpositions` | `postCalendarTranspositions` |
| `GET` | `/calendar_transpositions/{p1}` | `getCalendarTranspositionsByCalendarTranspositionId` |
| `PUT` | `/calendar_transpositions/{p1}` | `putCalendarTranspositionsByCalendarTranspositionId` |
| `DELETE` | `/calendar_transpositions/{p1}` | `deleteCalendarTranspositionsByCalendarTranspositionId` |
| `GET` | `/calendars/{p1}` | `getCalendarsByCalendarId` |
| `GET` | `/calendars/{p1}/calendar_transpositions` | `getCalendarsByCalendarIdCalendarTranspositions` |
| `GET` | `/captcha` | `getCaptcha` |
| `GET` | `/city_areas` | `getCityAreas` |
| `GET` | `/city_areas/{p1}` | `getCityAreasByCityAreaId` |
| `GET` | `/city_buildings` | `getCityBuildings` |
| `POST` | `/city_buildings` | `postCityBuildings` |
| `GET` | `/city_buildings/{p1}` | `getCityBuildingsByCityBuildingId` |
| `PUT` | `/city_buildings/{p1}` | `putCityBuildingsByCityBuildingId` |
| `DELETE` | `/city_buildings/{p1}` | `deleteCityBuildingsByCityBuildingId` |
| `GET` | `/city_buildings_categories` | `getCityBuildingsCategories` |
| `GET` | `/city_buildings_categories/{p1}` | `getCityBuildingsCategoriesByCityBuildingsCategoryId` |
| `GET` | `/city_districts` | `getCityDistricts` |
| `GET` | `/city_districts/{p1}` | `getCityDistrictsByCityDistrictId` |
| `GET` | `/class_levels` | `getClassLevels` |
| `GET` | `/class_levels/by_class_unit/{p1}` | `getClassLevelsByClassUnitByClassUnitId` |
| `GET` | `/class_levels/main_education` | `getClassLevelsMainEducation` |
| `GET` | `/class_levels/{p1}` | `getClassLevelsByClassLevelId` |
| `GET` | `/class_units` | `getClassUnits` |
| `POST` | `/class_units` | `postClassUnits` |
| `GET` | `/class_units/attestation_fixation` | `getClassUnitsAttestationFixation` |
| `POST` | `/class_units/class_to_building` | `postClassUnitsClassToBuilding` |
| `GET` | `/class_units/requires_decisions` | `getClassUnitsRequiresDecisions` |
| `GET` | `/class_units/{p1}` | `getClassUnitsByClassUnitId` |
| `PUT` | `/class_units/{p1}` | `putClassUnitsByClassUnitId` |
| `DELETE` | `/class_units/{p1}` | `deleteClassUnitsByClassUnitId` |
| `POST` | `/class_units/{p1}/attestation_fixation` | `postClassUnitsByClassUnitIdAttestationFixation` |
| `GET` | `/connected_parallel_curriculas` | `getConnectedParallelCurriculas` |
| `POST` | `/connected_parallel_curriculas` | `postConnectedParallelCurriculas` |
| `GET` | `/connected_parallel_curriculas/{p1}` | `getConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `PUT` | `/connected_parallel_curriculas/{p1}` | `putConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `DELETE` | `/connected_parallel_curriculas/{p1}` | `deleteConnectedParallelCurriculasByConnectedParallelCurriculaId` |
| `GET` | `/control_forms` | `getControlForms` |
| `POST` | `/control_forms` | `postControlForms` |
| `GET` | `/control_forms/tag/{p1}` | `getControlFormsTagByTag` |
| `GET` | `/control_forms/{p1}` | `getControlFormsByControlFormId` |
| `PUT` | `/control_forms/{p1}` | `putControlFormsByControlFormId` |
| `DELETE` | `/control_forms/{p1}` | `deleteControlFormsByControlFormId` |
| `PUT` | `/control_forms_group/{p1}` | `putControlFormsGroupByGroupId` |
| `GET` | `/controllable_items` | `getControllableItems` |
| `POST` | `/controllable_items` | `postControllableItems` |
| `GET` | `/controllable_items/{p1}` | `getControllableItemsByControllableItemId` |
| `PUT` | `/controllable_items/{p1}` | `putControllableItemsByControllableItemId` |
| `DELETE` | `/controllable_items/{p1}` | `deleteControllableItemsByControllableItemId` |
| `GET` | `/counties` | `getCounties` |
| `GET` | `/counties/{p1}` | `getCountiesByCountyName` |
| `GET` | `/credentials_change_requests` | `getCredentialsChangeRequests` |
| `POST` | `/credentials_change_requests` | `postCredentialsChangeRequests` |
| `GET` | `/credentials_change_requests/{p1}` | `getCredentialsChangeRequestsByCredentialsChangeRequestId` |
| `PUT` | `/credentials_change_requests/{p1}` | `putCredentialsChangeRequestsByCredentialsChangeRequestId` |
| `GET` | `/datasource_config` | `getDatasourceConfig` |
| `GET` | `/districts` | `getDistricts` |
| `GET` | `/districts/find_by_county_name` | `getDistrictsFindByCountyName` |
| `GET` | `/districts/find_by_name` | `getDistrictsFindByName` |
| `GET` | `/education_levels` | `getEducationLevels` |
| `GET` | `/education_levels/{p1}` | `getEducationLevelsByEducationLevelId` |
| `GET` | `/emias_medical_recommendations` | `getEmiasMedicalRecommendations` |
| `POST` | `/emias_medical_recommendations/person_exemption` | `postEmiasMedicalRecommendationsPersonExemption` |
| `POST` | `/emias_medical_recommendations/physical_training` | `postEmiasMedicalRecommendationsPhysicalTraining` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/event_tem` | `getEventTem` |
| `GET` | `/ex_mentors` | `getExMentors` |
| `GET` | `/exam/marks` | `getExamMarks` |
| `POST` | `/exam/marks` | `postExamMarks` |
| `PUT` | `/exam/marks/{p1}` | `putExamMarksByExamMarkId` |
| `DELETE` | `/exam/marks/{p1}` | `deleteExamMarksByExamMarkId` |
| `GET` | `/exam/subjects` | `getExamSubjects` |
| `GET` | `/examination_mark` | `getExaminationMark` |
| `POST` | `/examination_mark` | `postExaminationMark` |
| `PUT` | `/examination_mark/{p1}` | `putExaminationMarkByExaminationMarkId` |
| `DELETE` | `/examination_mark/{p1}` | `deleteExaminationMarkByExaminationMarkId` |
| `GET` | `/examination_subjects` | `getExaminationSubjects` |
| `GET` | `/examination_subjects/report` | `getExaminationSubjectsReport` |
| `PUT` | `/examination_subjects/{p1}` | `putExaminationSubjectsByExaminationSubjectClassLevelId` |
| `GET` | `/fgos_versions` | `getFgosVersions` |
| `GET` | `/final_marks` | `getFinalMarks` |
| `POST` | `/final_marks` | `postFinalMarks` |
| `GET` | `/final_marks/average` | `getFinalMarksAverage` |
| `POST` | `/final_marks/mass` | `postFinalMarksMass` |
| `GET` | `/final_marks/{p1}` | `getFinalMarksByFinalMarkId` |
| `PUT` | `/final_marks/{p1}` | `putFinalMarksByFinalMarkId` |
| `DELETE` | `/final_marks/{p1}` | `deleteFinalMarksByFinalMarkId` |
| `GET` | `/global_settings` | `getGlobalSettings` |
| `GET` | `/global_settings/value` | `getGlobalSettingsValue` |
| `PUT` | `/global_settings/{p1}` | `putGlobalSettingsByGlobalSettingId` |
| `GET` | `/grade_systems` | `getGradeSystems` |
| `POST` | `/grade_systems` | `postGradeSystems` |
| `GET` | `/grade_systems/criteria/{p1}` | `getGradeSystemsCriteriaByGradeSystemId` |
| `POST` | `/grade_systems/grade` | `postGradeSystemsGrade` |
| `GET` | `/grade_systems/grade/{p1}` | `getGradeSystemsGradeById` |
| `POST` | `/grade_systems/grade_by_ids` | `postGradeSystemsGradeByIds` |
| `GET` | `/grade_systems/{p1}` | `getGradeSystemsByGradeSystemId` |
| `PUT` | `/grade_systems/{p1}` | `putGradeSystemsByGradeSystemId` |
| `PUT` | `/hide_parent_users/{p1}` | `putHideParentUsersByHideParentUserId` |
| `GET` | `/home_base_periods` | `getHomeBasePeriods` |
| `POST` | `/home_base_periods` | `postHomeBasePeriods` |
| `GET` | `/home_base_periods/{p1}` | `getHomeBasePeriodsByHomeBasePeriodId` |
| `PUT` | `/home_base_periods/{p1}` | `putHomeBasePeriodsByHomeBasePeriodId` |
| `DELETE` | `/home_base_periods/{p1}` | `deleteHomeBasePeriodsByHomeBasePeriodId` |
| `DELETE` | `/home_base_periods/{p1}/check` | `deleteHomeBasePeriodsByHomeBasePeriodIdCheck` |
| `GET` | `/homework_absences` | `getHomeworkAbsences` |
| `POST` | `/homework_absences` | `postHomeworkAbsences` |
| `GET` | `/homework_absences/{p1}` | `getHomeworkAbsencesByHomeworkAbsenceId` |
| `PUT` | `/homework_absences/{p1}` | `putHomeworkAbsencesByHomeworkAbsenceId` |
| `DELETE` | `/homework_absences/{p1}` | `deleteHomeworkAbsencesByHomeworkAbsenceId` |
| `GET` | `/homework_changelogs` | `getHomeworkChangelogs` |
| `GET` | `/homework_changelogs/updated` | `getHomeworkChangelogsUpdated` |
| `GET` | `/homework_entries` | `getHomeworkEntries` |
| `POST` | `/homework_entries` | `postHomeworkEntries` |
| `GET` | `/homework_entries/{p1}` | `getHomeworkEntriesByHomeworkEntryId` |
| `PUT` | `/homework_entries/{p1}` | `putHomeworkEntriesByHomeworkEntryId` |
| `DELETE` | `/homework_entries/{p1}` | `deleteHomeworkEntriesByHomeworkEntryId` |
| `GET` | `/homework_entry_comments` | `getHomeworkEntryComments` |
| `POST` | `/homework_entry_comments` | `postHomeworkEntryComments` |
| `GET` | `/homework_entry_comments/{p1}` | `getHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `PUT` | `/homework_entry_comments/{p1}` | `putHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `DELETE` | `/homework_entry_comments/{p1}` | `deleteHomeworkEntryCommentsByHomeworkEntryCommentId` |
| `POST` | `/homework_entry_student_answer` | `postHomeworkEntryStudentAnswer` |
| `PUT` | `/homework_entry_student_answer/{p1}` | `putHomeworkEntryStudentAnswerById` |
| `POST` | `/homework_entry_teacher_answer` | `postHomeworkEntryTeacherAnswer` |
| `PUT` | `/homework_entry_teacher_answer/{p1}` | `putHomeworkEntryTeacherAnswerById` |
| `GET` | `/homework_presence` | `getHomeworkPresence` |
| `GET` | `/homeworks` | `getHomeworks` |
| `POST` | `/homeworks` | `postHomeworks` |
| `GET` | `/homeworks/check_access` | `getHomeworksCheckAccess` |
| `GET` | `/homeworks/{p1}` | `getHomeworksByHomeworkId` |
| `PUT` | `/homeworks/{p1}` | `putHomeworksByHomeworkId` |
| `DELETE` | `/homeworks/{p1}` | `deleteHomeworksByHomeworkId` |
| `DELETE` | `/homeworks/{p1}/forever` | `deleteHomeworksByHomeworkIdForever` |
| `GET` | `/homeworks/{p1}/restore` | `getHomeworksByHomeworkIdRestore` |
| `GET` | `/image_building` | `getImageBuilding` |
| `POST` | `/image_building` | `postImageBuilding` |
| `GET` | `/ispp_events` | `getIsppEvents` |
| `GET` | `/ispp_summary/{p1}` | `getIsppSummaryByStudentProfileId` |
| `GET` | `/journals/export` | `getJournalsExport` |
| `GET` | `/journals/get_last_download_date` | `getJournalsGetLastDownloadDate` |
| `GET` | `/journals/get_latest` | `getJournalsGetLatest` |
| `GET` | `/knowledge_fields` | `getKnowledgeFields` |
| `GET` | `/knowledge_fields/{p1}` | `getKnowledgeFieldsByKnowledgeFieldId` |
| `GET` | `/lesson_comments` | `getLessonComments` |
| `POST` | `/lesson_comments` | `postLessonComments` |
| `POST` | `/lesson_comments/for_group` | `postLessonCommentsForGroup` |
| `GET` | `/lesson_comments/{p1}` | `getLessonCommentsByLessonCommentId` |
| `PUT` | `/lesson_comments/{p1}` | `putLessonCommentsByLessonCommentId` |
| `DELETE` | `/lesson_comments/{p1}` | `deleteLessonCommentsByLessonCommentId` |
| `GET` | `/lms_proxy/clearCache` | `getLmsProxyClearCache` |
| `GET` | `/lms_proxy/getCacheNames` | `getLmsProxyGetCacheNames` |
| `GET` | `/lms_proxy/{p1}` | `getLmsProxyByEntity` |
| `POST` | `/lms_proxy/{p1}` | `postLmsProxyByEntity` |
| `PUT` | `/lms_proxy/{p1}` | `putLmsProxyByEntity` |
| `PATCH` | `/lms_proxy/{p1}` | `patchLmsProxyByEntity` |
| `DELETE` | `/lms_proxy/{p1}` | `deleteLmsProxyByEntity` |
| `HEAD` | `/lms_proxy/{p1}` | `headLmsProxyByEntity` |
| `OPTIONS` | `/lms_proxy/{p1}` | `optionsLmsProxyByEntity` |
| `GET` | `/lms_proxy/{p1}/*` | `getLmsProxyByEntityStar` |
| `POST` | `/lms_proxy/{p1}/*` | `postLmsProxyByEntityStar` |
| `PUT` | `/lms_proxy/{p1}/*` | `putLmsProxyByEntityStar` |
| `PATCH` | `/lms_proxy/{p1}/*` | `patchLmsProxyByEntityStar` |
| `DELETE` | `/lms_proxy/{p1}/*` | `deleteLmsProxyByEntityStar` |
| `HEAD` | `/lms_proxy/{p1}/*` | `headLmsProxyByEntityStar` |
| `OPTIONS` | `/lms_proxy/{p1}/*` | `optionsLmsProxyByEntityStar` |
| `GET` | `/lms_proxy/{p1}/*/*` | `getLmsProxyByEntityStarStar` |
| `POST` | `/lms_proxy/{p1}/*/*` | `postLmsProxyByEntityStarStar` |
| `PUT` | `/lms_proxy/{p1}/*/*` | `putLmsProxyByEntityStarStar` |
| `PATCH` | `/lms_proxy/{p1}/*/*` | `patchLmsProxyByEntityStarStar` |
| `DELETE` | `/lms_proxy/{p1}/*/*` | `deleteLmsProxyByEntityStarStar` |
| `HEAD` | `/lms_proxy/{p1}/*/*` | `headLmsProxyByEntityStarStar` |
| `OPTIONS` | `/lms_proxy/{p1}/*/*` | `optionsLmsProxyByEntityStarStar` |
| `GET` | `/locations` | `getLocations` |
| `GET` | `/locations/{p1}` | `getLocationsByLocationId` |
| `POST` | `/mark_attachments` | `postMarkAttachments` |
| `GET` | `/mark_attachments/by_mark/{p1}` | `getMarkAttachmentsByMarkByMarkId` |
| `PATCH` | `/mark_attachments/by_mark/{p1}` | `patchMarkAttachmentsByMarkByMarkId` |
| `GET` | `/mark_distrib` | `getMarkDistrib` |
| `GET` | `/marks` | `getMarks` |
| `POST` | `/marks` | `postMarks` |
| `POST` | `/marks/by_homework` | `postMarksByHomework` |
| `POST` | `/marks/marks_group` | `postMarksMarksGroup` |
| `GET` | `/marks/marks_presence` | `getMarksMarksPresence` |
| `GET` | `/marks/requires_decisions` | `getMarksRequiresDecisions` |
| `GET` | `/marks/{p1}` | `getMarksByMarkId` |
| `PUT` | `/marks/{p1}` | `putMarksByMarkId` |
| `DELETE` | `/marks/{p1}` | `deleteMarksByMarkId` |
| `GET` | `/marks/{p1}/restore` | `getMarksByMarkIdRestore` |
| `PUT` | `/marks/{p1}/restore_to/{p2}` | `putMarksByMarkIdRestoreToByScheduleItemId` |
| `POST` | `/marks_attachments` | `postMarksAttachments` |
| `DELETE` | `/marks_attachments` | `deleteMarksAttachments` |
| `POST` | `/marks_attachments/by_marks` | `postMarksAttachmentsByMarks` |
| `POST` | `/marks_attachments/storage_access` | `postMarksAttachmentsStorageAccess` |
| `POST` | `/marks_kr_attachments` | `postMarksKrAttachments` |
| `DELETE` | `/marks_kr_attachments` | `deleteMarksKrAttachments` |
| `POST` | `/marks_kr_attachments/by_marks` | `postMarksKrAttachmentsByMarks` |
| `POST` | `/marks_kr_attachments/storage_access` | `postMarksKrAttachmentsStorageAccess` |
| `GET` | `/match_deleted_lessons/attendances/start_match` | `getMatchDeletedLessonsAttendancesStartMatch` |
| `GET` | `/match_deleted_lessons/marks/start_match` | `getMatchDeletedLessonsMarksStartMatch` |
| `GET` | `/match_deleted_lessons/{p1}/status` | `getMatchDeletedLessonsByEntityStatus` |
| `GET` | `/merge_profiles` | `getMergeProfiles` |
| `GET` | `/methodical_associations` | `getMethodicalAssociations` |
| `POST` | `/methodical_associations` | `postMethodicalAssociations` |
| `GET` | `/methodical_associations/by_teachers` | `getMethodicalAssociationsByTeachers` |
| `GET` | `/methodical_associations/subjects` | `getMethodicalAssociationsSubjects` |
| `POST` | `/methodical_associations/teacher_profiles/selected` | `postMethodicalAssociationsTeacherProfilesSelected` |
| `GET` | `/methodical_associations/teacher_profiles_with_loads` | `getMethodicalAssociationsTeacherProfilesWithLoads` |
| `GET` | `/methodical_associations/{p1}` | `getMethodicalAssociationsByMethodicalAssociationId` |
| `PATCH` | `/methodical_associations/{p1}` | `patchMethodicalAssociationsByMethodicalAssociationId` |
| `DELETE` | `/methodical_associations/{p1}` | `deleteMethodicalAssociationsByMethodicalAssociationId` |
| `GET` | `/mock/external_context_usage` | `getMockExternalContextUsage` |
| `GET` | `/mock/external_context_usage/disabled` | `getMockExternalContextUsageDisabled` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/nonattendance_reasons` | `getNonattendanceReasons` |
| `POST` | `/nonattendance_reasons` | `postNonattendanceReasons` |
| `GET` | `/nonattendance_reasons/{p1}/` | `getNonattendanceReasonsByNonattendanceReasonId` |
| `PUT` | `/nonattendance_reasons/{p1}/` | `putNonattendanceReasonsByNonattendanceReasonId` |
| `DELETE` | `/nonattendance_reasons/{p1}/` | `deleteNonattendanceReasonsByNonattendanceReasonId` |
| `GET` | `/object_status_ref` | `getObjectStatusRef` |
| `GET` | `/object_status_ref/list_by_filter` | `getObjectStatusRefListByFilter` |
| `GET` | `/olympiads/levels` | `getOlympiadsLevels` |
| `GET` | `/olympiads/subjects` | `getOlympiadsSubjects` |
| `DELETE` | `/olympiads/{p1}` | `deleteOlympiadsByOlympiadId` |
| `GET` | `/periods` | `getPeriods` |
| `GET` | `/periods/{p1}` | `getPeriodsByPeriodId` |
| `GET` | `/periods_schedules` | `getPeriodsSchedules` |
| `POST` | `/periods_schedules` | `postPeriodsSchedules` |
| `GET` | `/periods_schedules/{p1}` | `getPeriodsSchedulesByPeriodScheduleId` |
| `PUT` | `/periods_schedules/{p1}` | `putPeriodsSchedulesByPeriodScheduleId` |
| `DELETE` | `/periods_schedules/{p1}` | `deletePeriodsSchedulesByPeriodScheduleId` |
| `POST` | `/periods_schedules/{p1}/copy` | `postPeriodsSchedulesByPeriodScheduleIdCopy` |
| `POST` | `/periods_schedules/{p1}/periods` | `postPeriodsSchedulesByPeriodScheduleIdPeriods` |
| `PUT` | `/periods_schedules/{p1}/periods` | `putPeriodsSchedulesByPeriodScheduleIdPeriods` |
| `PUT` | `/periods_schedules/{p1}/periods/{p2}` | `putPeriodsSchedulesByPeriodScheduleIdPeriodsByPeriodId` |
| `DELETE` | `/periods_schedules/{p1}/periods/{p2}` | `deletePeriodsSchedulesByPeriodScheduleIdPeriodsByPeriodId` |
| `GET` | `/print_config` | `getPrintConfig` |
| `POST` | `/print_config` | `postPrintConfig` |
| `GET` | `/print_config/{p1}` | `getPrintConfigByPrintConfigId` |
| `PUT` | `/print_config/{p1}` | `putPrintConfigByPrintConfigId` |
| `DELETE` | `/print_config/{p1}` | `deletePrintConfigByPrintConfigId` |
| `GET` | `/professions` | `getProfessions` |
| `GET` | `/profile_class_unit_version/{p1}` | `getProfileClassUnitVersionByProfileId` |
| `GET` | `/profile_rights` | `getProfileRights` |
| `POST` | `/profile_rights` | `postProfileRights` |
| `DELETE` | `/profile_rights/{p1}` | `deleteProfileRightsByProfileId` |
| `DELETE` | `/profile_rights/{p1}/{p2}` | `deleteProfileRightsByProfileIdByRightId` |
| `GET` | `/profile_subscriptions` | `getProfileSubscriptions` |
| `POST` | `/profile_subscriptions` | `postProfileSubscriptions` |
| `GET` | `/profile_subscriptions/{p1}` | `getProfileSubscriptionsByProfileSubscriptionId` |
| `PUT` | `/profile_subscriptions/{p1}` | `putProfileSubscriptionsByProfileSubscriptionId` |
| `DELETE` | `/profile_subscriptions/{p1}` | `deleteProfileSubscriptionsByProfileSubscriptionId` |
| `GET` | `/profiles` | `getProfiles` |
| `GET` | `/profiles/{p1}` | `getProfilesByProfileId` |
| `GET` | `/registry_status` | `getRegistryStatus` |
| `GET` | `/registry_students` | `getRegistryStudents` |
| `GET` | `/registry_teachers` | `getRegistryTeachers` |
| `GET` | `/reports/sanpin_schedule` | `getReportsSanpinSchedule` |
| `GET` | `/requires_decisions/count` | `getRequiresDecisionsCount` |
| `GET` | `/requires_decisions/filter/groups` | `getRequiresDecisionsFilterGroups` |
| `GET` | `/requires_decisions/group_without_final_marks` | `getRequiresDecisionsGroupWithoutFinalMarks` |
| `GET` | `/requires_decisions/journal_checks` | `getRequiresDecisionsJournalChecks` |
| `GET` | `/requires_decisions/students_without_curricula` | `getRequiresDecisionsStudentsWithoutCurricula` |
| `GET` | `/requires_decisions/test_lessons` | `getRequiresDecisionsTestLessons` |
| `GET` | `/rights` | `getRights` |
| `GET` | `/rights/{p1}` | `getRightsByRightId` |
| `GET` | `/room_types` | `getRoomTypes` |
| `POST` | `/room_types` | `postRoomTypes` |
| `GET` | `/room_types/{p1}` | `getRoomTypesByRoomTypeId` |
| `PUT` | `/room_types/{p1}` | `putRoomTypesByRoomTypeId` |
| `DELETE` | `/room_types/{p1}` | `deleteRoomTypesByRoomTypeId` |
| `GET` | `/rooms` | `getRooms` |
| `POST` | `/rooms` | `postRooms` |
| `GET` | `/rooms/{p1}` | `getRoomsByRoomId` |
| `PUT` | `/rooms/{p1}` | `putRoomsByRoomId` |
| `DELETE` | `/rooms/{p1}` | `deleteRoomsByRoomId` |
| `POST` | `/s3_attachments/storage_access` | `postS3AttachmentsStorageAccess` |
| `GET` | `/school_attestation_meta` | `getSchoolAttestationMeta` |
| `POST` | `/school_attestation_meta` | `postSchoolAttestationMeta` |
| `GET` | `/school_attestation_meta/{p1}` | `getSchoolAttestationMetaBySchoolAttestationMetaId` |
| `PUT` | `/school_attestation_meta/{p1}` | `putSchoolAttestationMetaBySchoolAttestationMetaId` |
| `DELETE` | `/school_attestation_meta/{p1}` | `deleteSchoolAttestationMetaBySchoolAttestationMetaId` |
| `GET` | `/school_settings` | `getSchoolSettings` |
| `PUT` | `/school_settings` | `putSchoolSettings` |
| `POST` | `/school_settings/attachment` | `postSchoolSettingsAttachment` |
| `DELETE` | `/school_settings/attachment/{p1}` | `deleteSchoolSettingsAttachmentBySchoolSettingAttachmentId` |
| `GET` | `/school_settings/average_mark_ranges` | `getSchoolSettingsAverageMarkRanges` |
| `GET` | `/school_settings/get_setting` | `getSchoolSettingsGetSetting` |
| `PUT` | `/school_settings/update_setting` | `putSchoolSettingsUpdateSetting` |
| `PUT` | `/school_settings/{p1}/average_mark_ranges` | `putSchoolSettingsBySchoolSettingIdAverageMarkRanges` |
| `GET` | `/schools` | `getSchools` |
| `GET` | `/schools/county` | `getSchoolsCounty` |
| `GET` | `/schools/school_organization` | `getSchoolsSchoolOrganization` |
| `GET` | `/schools/{p1}` | `getSchoolsBySchoolId` |
| `GET` | `/shown_tutorials` | `getShownTutorials` |
| `POST` | `/shown_tutorials` | `postShownTutorials` |
| `PUT` | `/shown_tutorials/{p1}` | `putShownTutorialsByShownTutorialId` |
| `GET` | `/smart_results` | `getSmartResults` |
| `GET` | `/smart_results/{p1}` | `getSmartResultsBySmartResultId` |
| `PATCH` | `/smart_results/{p1}/viewed` | `patchSmartResultsBySmartResultIdViewed` |
| `GET` | `/split_chat/can_create_or_delete_subscription` | `getSplitChatCanCreateOrDeleteSubscription` |
| `GET` | `/split_chat/check_admin_for_user` | `getSplitChatCheckAdminForUser` |
| `GET` | `/split_chat/filters_reported_messages` | `getSplitChatFiltersReportedMessages` |
| `GET` | `/split_chat/get_profile_full_name` | `getSplitChatGetProfileFullName` |
| `GET` | `/split_chat/get_profile_id_by_search_string` | `getSplitChatGetProfileIdBySearchString` |
| `GET` | `/split_chat/get_profiles_info` | `getSplitChatGetProfilesInfo` |
| `GET` | `/split_chat/get_system_profile_id` | `getSplitChatGetSystemProfileId` |
| `GET` | `/split_chat/load_patterns` | `getSplitChatLoadPatterns` |
| `GET` | `/stationery` | `getStationery` |
| `POST` | `/stationery` | `postStationery` |
| `GET` | `/stationery/delete` | `getStationeryDelete` |
| `GET` | `/stationery/{p1}` | `getStationeryByStationeryId` |
| `PUT` | `/stationery/{p1}` | `putStationeryByStationeryId` |
| `DELETE` | `/stationery/{p1}` | `deleteStationeryByStationeryId` |
| `GET` | `/student_bag` | `getStudentBag` |
| `POST` | `/student_bag` | `postStudentBag` |
| `GET` | `/student_bag/{p1}` | `getStudentBagByStudentBagId` |
| `PUT` | `/student_bag/{p1}` | `putStudentBagByStudentBagId` |
| `DELETE` | `/student_bag/{p1}` | `deleteStudentBagByStudentBagId` |
| `GET` | `/student_digests` | `getStudentDigests` |
| `POST` | `/student_digests` | `postStudentDigests` |
| `PUT` | `/student_digests` | `putStudentDigests` |
| `GET` | `/student_digests/{p1}` | `getStudentDigestsByStudentDigestId` |
| `DELETE` | `/student_digests/{p1}` | `deleteStudentDigestsByStudentDigestId` |
| `GET` | `/student_homeworks` | `getStudentHomeworks` |
| `GET` | `/student_homeworks/{p1}` | `getStudentHomeworksByStudentHomeworkId` |
| `PUT` | `/student_homeworks/{p1}` | `putStudentHomeworksByStudentHomeworkId` |
| `GET` | `/student_homeworks_discrepancy` | `getStudentHomeworksDiscrepancy` |
| `POST` | `/student_homeworks_discrepancy` | `postStudentHomeworksDiscrepancy` |
| `GET` | `/student_homeworks_discrepancy/{p1}` | `getStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `PUT` | `/student_homeworks_discrepancy/{p1}` | `putStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `DELETE` | `/student_homeworks_discrepancy/{p1}` | `deleteStudentHomeworksDiscrepancyByStudentHomeworksDiscrepancyId` |
| `GET` | `/student_markers` | `getStudentMarkers` |
| `POST` | `/student_markers` | `postStudentMarkers` |
| `PUT` | `/student_markers/{p1}` | `putStudentMarkersByStudentMarkersId` |
| `DELETE` | `/student_markers/{p1}` | `deleteStudentMarkersByStudentMarkersId` |
| `GET` | `/student_profiles` | `getStudentProfiles` |
| `POST` | `/student_profiles/eks_cmd_message` | `postStudentProfilesEksCmdMessage` |
| `GET` | `/student_profiles/physical_medical_groups` | `getStudentProfilesPhysicalMedicalGroups` |
| `GET` | `/student_profiles/requires_decisions` | `getStudentProfilesRequiresDecisions` |
| `GET` | `/student_profiles/{p1}` | `getStudentProfilesByStudentProfileId` |
| `PUT` | `/student_profiles/{p1}` | `putStudentProfilesByStudentProfileId` |
| `GET` | `/study_books` | `getStudyBooks` |
| `POST` | `/study_books` | `postStudyBooks` |
| `GET` | `/study_books/delete` | `getStudyBooksDelete` |
| `GET` | `/study_books/{p1}` | `getStudyBooksByStudyBookId` |
| `PUT` | `/study_books/{p1}` | `putStudyBooksByStudyBookId` |
| `DELETE` | `/study_books/{p1}` | `deleteStudyBooksByStudyBookId` |
| `GET` | `/study_profiles` | `getStudyProfiles` |
| `POST` | `/study_profiles` | `postStudyProfiles` |
| `GET` | `/study_profiles/{p1}` | `getStudyProfilesByStudyProfileId` |
| `PUT` | `/study_profiles/{p1}` | `putStudyProfilesByStudyProfileId` |
| `DELETE` | `/study_profiles/{p1}` | `deleteStudyProfilesByStudyProfileId` |
| `GET` | `/subjects` | `getSubjects` |
| `POST` | `/subjects` | `postSubjects` |
| `GET` | `/subjects/clear_cache` | `getSubjectsClearCache` |
| `GET` | `/subjects/examination` | `getSubjectsExamination` |
| `GET` | `/subjects/requires_decisions` | `getSubjectsRequiresDecisions` |
| `GET` | `/subjects/selected` | `getSubjectsSelected` |
| `GET` | `/subjects/{p1}` | `getSubjectsBySubjectId` |
| `PUT` | `/subjects/{p1}` | `putSubjectsBySubjectId` |
| `DELETE` | `/subjects/{p1}` | `deleteSubjectsBySubjectId` |
| `GET` | `/subjects/{p1}/restore` | `getSubjectsBySubjectIdRestore` |
| `GET` | `/subscriptions` | `getSubscriptions` |
| `POST` | `/subscriptions` | `postSubscriptions` |
| `GET` | `/subscriptions/{p1}` | `getSubscriptionsBySubscriptionId` |
| `PUT` | `/subscriptions/{p1}` | `putSubscriptionsBySubscriptionId` |
| `DELETE` | `/subscriptions/{p1}` | `deleteSubscriptionsBySubscriptionId` |
| `GET` | `/subsystems` | `getSubsystems` |
| `GET` | `/subsystems/{p1}` | `getSubsystemsBySubsystemId` |
| `GET` | `/targeting` | `getTargeting` |
| `GET` | `/teacher_logs` | `getTeacherLogs` |
| `GET` | `/teacher_profiles` | `getTeacherProfiles` |
| `POST` | `/teacher_profiles` | `postTeacherProfiles` |
| `GET` | `/teacher_profiles/requires_decisions` | `getTeacherProfilesRequiresDecisions` |
| `GET` | `/teacher_profiles/{p1}` | `getTeacherProfilesByTeacherProfileId` |
| `PUT` | `/teacher_profiles/{p1}` | `putTeacherProfilesByTeacherProfileId` |
| `DELETE` | `/teacher_profiles/{p1}` | `deleteTeacherProfilesByTeacherProfileId` |
| `PATCH` | `/teacher_profiles/{p1}/confirm_dismission` | `patchTeacherProfilesByTeacherProfileIdConfirmDismission` |
| `GET` | `/teacher_working_hours/by_teacher/{p1}` | `getTeacherWorkingHoursByTeacherByTeacherId` |
| `GET` | `/templates` | `getTemplates` |
| `GET` | `/training_camp` | `getTrainingCamp` |
| `GET` | `/user_children/children_ids` | `getUserChildrenChildrenIds` |
| `GET` | `/user_relationships` | `getUserRelationships` |
| `POST` | `/user_relationships` | `postUserRelationships` |
| `GET` | `/user_relationships/{p1}` | `getUserRelationshipsByUserRelationshipId` |
| `PUT` | `/user_relationships/{p1}` | `putUserRelationshipsByUserRelationshipId` |
| `DELETE` | `/user_relationships/{p1}` | `deleteUserRelationshipsByUserRelationshipId` |
| `GET` | `/week_days` | `getWeekDays` |
| `POST` | `/week_days/week` | `postWeekDaysWeek` |
| `GET` | `/week_days/{p1}` | `getWeekDaysByWeekDayId` |
| `PUT` | `/week_days/{p1}` | `putWeekDaysByWeekDayId` |

## PlanApi

База `planPath` (школьная ветка): `/api/ej/plan/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/academic_years/{p1}/can_edit_parallel_curriculum_students` | `getAcademicYearsByAcademicYearIdCanEditParallelCurriculumStudents` |
| `PUT` | `/cache/invalidate_file_template` | `putCacheInvalidateFileTemplate` |
| `GET` | `/calendar_lessons` | `getCalendarLessons` |
| `GET` | `/calendar_plans` | `getCalendarPlans` |
| `POST` | `/calendar_plans` | `postCalendarPlans` |
| `POST` | `/calendar_plans/for_group/{p1}` | `postCalendarPlansForGroupByGroupId` |
| `GET` | `/calendar_plans/info` | `getCalendarPlansInfo` |
| `GET` | `/calendar_plans/plan_lesson/{p1}` | `getCalendarPlansPlanLessonByLessonPlanId` |
| `PUT` | `/calendar_plans/plan_lesson/{p1}` | `putCalendarPlansPlanLessonByLessonPlanId` |
| `GET` | `/calendar_plans/{p1}` | `getCalendarPlansByPlanId` |
| `PUT` | `/calendar_plans/{p1}` | `putCalendarPlansByPlanId` |
| `DELETE` | `/calendar_plans/{p1}` | `deleteCalendarPlansByPlanId` |
| `POST` | `/calendar_plans/{p1}/finish` | `postCalendarPlansByPlanIdFinish` |
| `GET` | `/calendar_plans/{p1}/lessons` | `getCalendarPlansByPlanIdLessons` |
| `GET` | `/calendar_plans/{p1}/lessons/{p2}` | `getCalendarPlansByPlanIdLessonsByLessonId` |
| `PUT` | `/calendar_plans/{p1}/lessons/{p2}` | `putCalendarPlansByPlanIdLessonsByLessonId` |
| `POST` | `/calendar_plans/{p1}/recalc` | `postCalendarPlansByPlanIdRecalc` |
| `GET` | `/check_errbit` | `getCheckErrbit` |
| `GET` | `/class_units/{p1}/students` | `getClassUnitsByClassUnitIdStudents` |
| `GET` | `/class_units/{p1}/students/by-groups` | `getClassUnitsByClassUnitIdStudentsByGroups` |
| `GET` | `/class_units/{p1}/students/groups` | `getClassUnitsByClassUnitIdStudentsGroups` |
| `GET` | `/class_units/{p1}/subjects/subgroups` | `getClassUnitsByClassUnitIdSubjectsSubgroups` |
| `GET` | `/course_lesson_topic_results` | `getCourseLessonTopicResults` |
| `POST` | `/course_lesson_topic_results` | `postCourseLessonTopicResults` |
| `GET` | `/course_lesson_topic_results/{p1}` | `getCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `PUT` | `/course_lesson_topic_results/{p1}` | `putCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `DELETE` | `/course_lesson_topic_results/{p1}` | `deleteCourseLessonTopicResultsByCourseLessonTopicResultId` |
| `POST` | `/course_lesson_topic_results/{p1}/copy` | `postCourseLessonTopicResultsByCourseLessonTopicResultIdCopy` |
| `GET` | `/distance_lessons` | `getDistanceLessons` |
| `POST` | `/distance_lessons` | `postDistanceLessons` |
| `PUT` | `/distance_lessons` | `putDistanceLessons` |
| `DELETE` | `/distance_lessons/{p1}` | `deleteDistanceLessonsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/group_comments` | `getGroupComments` |
| `POST` | `/group_comments` | `postGroupComments` |
| `GET` | `/group_comments/{p1}` | `getGroupCommentsById` |
| `PUT` | `/group_comments/{p1}` | `putGroupCommentsById` |
| `DELETE` | `/group_comments/{p1}` | `deleteGroupCommentsById` |
| `GET` | `/group_students` | `getGroupStudents` |
| `POST` | `/group_students` | `postGroupStudents` |
| `GET` | `/group_students/{p1}` | `getGroupStudentsByAssignmentId` |
| `PUT` | `/group_students/{p1}` | `putGroupStudentsByAssignmentId` |
| `DELETE` | `/group_students/{p1}` | `deleteGroupStudentsByAssignmentId` |
| `PUT` | `/group_students/{p1}/restore` | `putGroupStudentsByAssignmentIdRestore` |
| `GET` | `/groups` | `getGroups` |
| `POST` | `/groups` | `postGroups` |
| `GET` | `/groups/assignments` | `getGroupsAssignments` |
| `GET` | `/groups/groups_student_for_homework` | `getGroupsGroupsStudentForHomework` |
| `GET` | `/groups/incompatible` | `getGroupsIncompatible` |
| `GET` | `/groups/recommended` | `getGroupsRecommended` |
| `GET` | `/groups/unattached` | `getGroupsUnattached` |
| `GET` | `/groups/{p1}` | `getGroupsByGroupId` |
| `PUT` | `/groups/{p1}` | `putGroupsByGroupId` |
| `DELETE` | `/groups/{p1}` | `deleteGroupsByGroupId` |
| `GET` | `/groups/{p1}/connection` | `getGroupsByGroupIdConnection` |
| `GET` | `/groups/{p1}/load` | `getGroupsByGroupIdLoad` |
| `POST` | `/import/lesson_plan` | `postImportLessonPlan` |
| `POST` | `/individual_curriculum` | `postIndividualCurriculum` |
| `GET` | `/individual_curriculum/{p1}` | `getIndividualCurriculumByIupProcessId` |
| `GET` | `/journal_checks` | `getJournalChecks` |
| `POST` | `/journal_checks` | `postJournalChecks` |
| `PATCH` | `/journal_checks/finish/{p1}` | `patchJournalChecksFinishById` |
| `GET` | `/journal_checks/{p1}` | `getJournalChecksById` |
| `PUT` | `/journal_checks/{p1}` | `putJournalChecksById` |
| `PATCH` | `/journal_checks/{p1}` | `patchJournalChecksById` |
| `DELETE` | `/journal_checks/{p1}` | `deleteJournalChecksByJournalCheckId` |
| `PUT` | `/journal_checks/{p1}/remark/{p2}` | `putJournalChecksByJournalCheckIdRemarkById` |
| `DELETE` | `/journal_checks/{p1}/remark/{p2}` | `deleteJournalChecksByJournalCheckIdRemarkById` |
| `PUT` | `/journal_checks/{p1}/view` | `putJournalChecksByJournalCheckIdView` |
| `POST` | `/lesson_kr_attachments` | `postLessonKrAttachments` |
| `DELETE` | `/lesson_kr_attachments` | `deleteLessonKrAttachments` |
| `POST` | `/lesson_kr_attachments/by_lesson` | `postLessonKrAttachmentsByLesson` |
| `POST` | `/lesson_kr_attachments/storage_access` | `postLessonKrAttachmentsStorageAccess` |
| `GET` | `/lesson_modules` | `getLessonModules` |
| `GET` | `/lesson_plans` | `getLessonPlans` |
| `POST` | `/lesson_plans` | `postLessonPlans` |
| `PUT` | `/lesson_plans/bind_material_to_lesson` | `putLessonPlansBindMaterialToLesson` |
| `GET` | `/lesson_plans/file_templates` | `getLessonPlansFileTemplates` |
| `GET` | `/lesson_plans/{p1}` | `getLessonPlansByPlanId` |
| `PUT` | `/lesson_plans/{p1}` | `putLessonPlansByPlanId` |
| `DELETE` | `/lesson_plans/{p1}` | `deleteLessonPlansByPlanId` |
| `POST` | `/lesson_plans/{p1}/copy` | `postLessonPlansByPlanIdCopy` |
| `GET` | `/lesson_plans/{p1}/modules` | `getLessonPlansByPlanIdModules` |
| `POST` | `/lesson_plans/{p1}/modules` | `postLessonPlansByPlanIdModules` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}` | `getLessonPlansByPlanIdModulesByModuleId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}` | `putLessonPlansByPlanIdModulesByModuleId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}` | `deleteLessonPlansByPlanIdModulesByModuleId` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics` | `getLessonPlansByPlanIdModulesByModuleIdTopics` |
| `POST` | `/lesson_plans/{p1}/modules/{p2}/topics` | `postLessonPlansByPlanIdModulesByModuleIdTopics` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `putLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}` | `deleteLessonPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessons` |
| `POST` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons` | `postLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessons` |
| `GET` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `getLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `PUT` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `putLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `DELETE` | `/lesson_plans/{p1}/modules/{p2}/topics/{p3}/lessons/{p4}` | `deleteLessonPlansByPlanIdModulesByModuleIdTopicsByTopicIdLessonsByLessonId` |
| `GET` | `/lesson_replacements` | `getLessonReplacements` |
| `POST` | `/lesson_replacements` | `postLessonReplacements` |
| `GET` | `/lesson_replacements/{p1}` | `getLessonReplacementsByReplacementId` |
| `PUT` | `/lesson_replacements/{p1}` | `putLessonReplacementsByReplacementId` |
| `DELETE` | `/lesson_replacements/{p1}` | `deleteLessonReplacementsByReplacementId` |
| `GET` | `/lesson_schedule_transfers` | `getLessonScheduleTransfers` |
| `POST` | `/lesson_schedule_transfers` | `postLessonScheduleTransfers` |
| `DELETE` | `/lesson_schedule_transfers/{p1}` | `deleteLessonScheduleTransfersByLessonScheduleTransferId` |
| `GET` | `/loads` | `getLoads` |
| `GET` | `/loads/{p1}/frequency` | `getLoadsByAcademicYearIdFrequency` |
| `GET` | `/metagroup_iup` | `getMetagroupIup` |
| `PUT` | `/metagroup_iup/{p1}` | `putMetagroupIupById` |
| `POST` | `/metagroup_iup/{p1}/copy` | `postMetagroupIupByIdCopy` |
| `POST` | `/metagroup_iup_students` | `postMetagroupIupStudents` |
| `GET` | `/metagroup_iup_students/list` | `getMetagroupIupStudentsList` |
| `POST` | `/metagroup_iup_students/list` | `postMetagroupIupStudentsList` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/parallel_curricula` | `getParallelCurricula` |
| `POST` | `/parallel_curricula` | `postParallelCurricula` |
| `DELETE` | `/parallel_curricula/unlink` | `deleteParallelCurriculaUnlink` |
| `GET` | `/parallel_curricula/{p1}` | `getParallelCurriculaByParallelCurriculumId` |
| `PUT` | `/parallel_curricula/{p1}` | `putParallelCurriculaByParallelCurriculumId` |
| `DELETE` | `/parallel_curricula/{p1}` | `deleteParallelCurriculaByParallelCurriculumId` |
| `GET` | `/parallel_curricula/{p1}/class_units/{p2}/students` | `getParallelCurriculaByParallelCurriculumIdClassUnitsByClassUnitIdStudents` |
| `PUT` | `/parallel_curricula/{p1}/class_units/{p2}/students` | `putParallelCurriculaByParallelCurriculumIdClassUnitsByClassUnitIdStudents` |
| `POST` | `/parallel_curricula/{p1}/copy` | `postParallelCurriculaByFromIdCopy` |
| `DELETE` | `/parallel_curricula/{p1}/empty_groups` | `deleteParallelCurriculaByParallelCurriculumIdEmptyGroups` |
| `GET` | `/parallel_curricula/{p1}/subjects` | `getParallelCurriculaByParallelCurriculumIdSubjects` |
| `POST` | `/parallel_curricula/{p1}/subjects` | `postParallelCurriculaByParallelCurriculumIdSubjects` |
| `GET` | `/parallel_curricula/{p1}/subjects/{p2}` | `getParallelCurriculaByParallelCurriculumIdSubjectsBySubjectId` |
| `PUT` | `/parallel_curricula/{p1}/subjects/{p2}` | `putParallelCurriculaByParallelCurriculumIdSubjectsBySubjectId` |
| `DELETE` | `/parallel_curricula/{p1}/subjects/{p2}` | `deleteParallelCurriculaByParallelCurriculumIdSubjectsBySubjectId` |
| `POST` | `/parallel_curricula/{p1}/subjects/{p2}/recalculate_hours` | `postParallelCurriculaByParallelCurriculumIdSubjectsBySubjectIdRecalculateHours` |
| `GET` | `/parallel_curriculum_assignments` | `getParallelCurriculumAssignments` |
| `POST` | `/parallel_curriculum_assignments` | `postParallelCurriculumAssignments` |
| `POST` | `/parallel_curriculum_assignments/check` | `postParallelCurriculumAssignmentsCheck` |
| `POST` | `/parallel_curriculum_assignments/checkIgnoreHomebase` | `postParallelCurriculumAssignmentsCheckIgnoreHomebase` |
| `GET` | `/parallel_curriculum_assignments/{p1}` | `getParallelCurriculumAssignmentsById` |
| `PUT` | `/parallel_curriculum_assignments/{p1}` | `putParallelCurriculumAssignmentsById` |
| `DELETE` | `/parallel_curriculum_assignments/{p1}` | `deleteParallelCurriculumAssignmentsById` |
| `PUT` | `/parallel_curriculum_assignments/{p1}/restore` | `putParallelCurriculumAssignmentsByIdRestore` |
| `PUT` | `/ping/test-admin` | `putPingTestAdmin` |
| `GET` | `/ping/{p1}` | `getPingByQuery` |
| `GET` | `/platforms` | `getPlatforms` |
| `GET` | `/results` | `getResults` |
| `GET` | `/rooms` | `getRooms` |
| `GET` | `/schedule_items` | `getScheduleItems` |
| `GET` | `/schedule_items/by_date` | `getScheduleItemsByDate` |
| `GET` | `/schedule_items/group_with_nearest_schedule_item` | `getScheduleItemsGroupWithNearestScheduleItem` |
| `GET` | `/schedule_items/nearby` | `getScheduleItemsNearby` |
| `GET` | `/schedule_items/schedule_items_per_date` | `getScheduleItemsScheduleItemsPerDate` |
| `GET` | `/schedule_items/short` | `getScheduleItemsShort` |
| `GET` | `/schedule_items/{p1}/accessible_teachers` | `getScheduleItemsByItemIdAccessibleTeachers` |
| `POST` | `/schedule_transfers` | `postScheduleTransfers` |
| `DELETE` | `/schedule_transfers/{p1}` | `deleteScheduleTransfersByTransferId` |
| `GET` | `/schedules` | `getSchedules` |
| `POST` | `/schedules` | `postSchedules` |
| `GET` | `/schedules/allocate` | `getSchedulesAllocate` |
| `GET` | `/schedules/items` | `getSchedulesItems` |
| `DELETE` | `/schedules/items_by_date` | `deleteSchedulesItemsByDate` |
| `DELETE` | `/schedules/weeks` | `deleteSchedulesWeeks` |
| `GET` | `/schedules/{p1}` | `getSchedulesByScheduleId` |
| `PUT` | `/schedules/{p1}` | `putSchedulesByScheduleId` |
| `DELETE` | `/schedules/{p1}` | `deleteSchedulesByScheduleId` |
| `POST` | `/schedules/{p1}/copy` | `postSchedulesByScheduleIdCopy` |
| `POST` | `/schedules/{p1}/copy_check` | `postSchedulesByScheduleIdCopyCheck` |
| `GET` | `/schedules/{p1}/items` | `getSchedulesByScheduleIdItems` |
| `POST` | `/schedules/{p1}/items` | `postSchedulesByScheduleIdItems` |
| `GET` | `/schedules/{p1}/items/{p2}` | `getSchedulesByScheduleIdItemsByItemId` |
| `PUT` | `/schedules/{p1}/items/{p2}` | `putSchedulesByScheduleIdItemsByItemId` |
| `DELETE` | `/schedules/{p1}/items/{p2}` | `deleteSchedulesByScheduleIdItemsByItemId` |
| `GET` | `/school_days/school_days_list` | `getSchoolDaysSchoolDaysList` |
| `GET` | `/school_platform` | `getSchoolPlatform` |
| `PUT` | `/school_platform` | `putSchoolPlatform` |
| `GET` | `/study_levels` | `getStudyLevels` |
| `GET` | `/subject_program_levels` | `getSubjectProgramLevels` |
| `GET` | `/subject_projects` | `getSubjectProjects` |
| `GET` | `/tasks/{p1}` | `getTasksByTaskId` |
| `GET` | `/teacher_loads` | `getTeacherLoads` |
| `GET` | `/teachers/{p1}` | `getTeachersBySubjectId` |
| `GET` | `/teachers/{p1}/groups` | `getTeachersByTeacherIdGroups` |
| `GET` | `/test_lessons` | `getTestLessons` |
| `PUT` | `/test_lessons` | `putTestLessons` |
| `GET` | `/test_lessons/sanpin` | `getTestLessonsSanpin` |
| `GET` | `/thematic_frames` | `getThematicFrames` |
| `GET` | `/thematic_frames/didactic_units` | `getThematicFramesDidacticUnits` |
| `GET` | `/thematic_plans` | `getThematicPlans` |
| `POST` | `/thematic_plans` | `postThematicPlans` |
| `GET` | `/thematic_plans/{p1}` | `getThematicPlansByPlanId` |
| `PUT` | `/thematic_plans/{p1}` | `putThematicPlansByPlanId` |
| `DELETE` | `/thematic_plans/{p1}` | `deleteThematicPlansByPlanId` |
| `POST` | `/thematic_plans/{p1}/copy` | `postThematicPlansByPlanIdCopy` |
| `GET` | `/thematic_plans/{p1}/modules` | `getThematicPlansByPlanIdModules` |
| `POST` | `/thematic_plans/{p1}/modules` | `postThematicPlansByPlanIdModules` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}` | `getThematicPlansByPlanIdModulesByModuleId` |
| `PUT` | `/thematic_plans/{p1}/modules/{p2}` | `putThematicPlansByPlanIdModulesByModuleId` |
| `DELETE` | `/thematic_plans/{p1}/modules/{p2}` | `deleteThematicPlansByPlanIdModulesByModuleId` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}/topics` | `getThematicPlansByPlanIdModulesByModuleIdTopics` |
| `POST` | `/thematic_plans/{p1}/modules/{p2}/topics` | `postThematicPlansByPlanIdModulesByModuleIdTopics` |
| `GET` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `getThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `PUT` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `putThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `DELETE` | `/thematic_plans/{p1}/modules/{p2}/topics/{p3}` | `deleteThematicPlansByPlanIdModulesByModuleIdTopicsByTopicId` |
| `GET` | `/vcs/remote_schedule_items` | `getVcsRemoteScheduleItems` |
| `GET` | `/years` | `getYears` |

## ReportApi

База `reportPath` (школьная ветка): `/api/ej/report/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/academic_debt/json` | `getAcademicDebtJson` |
| `GET` | `/academic_debt/xlsx` | `getAcademicDebtXlsx` |
| `GET` | `/ae_control_forms/xlsx` | `getAeControlFormsXlsx` |
| `GET` | `/attestation_duplicate_registry/{p1}` | `getAttestationDuplicateRegistryById` |
| `GET` | `/attestation_failed/pdf` | `getAttestationFailedPdf` |
| `GET` | `/attestation_failed/xlsx` | `getAttestationFailedXlsx` |
| `GET` | `/attestation_fixation/pdf` | `getAttestationFixationPdf` |
| `GET` | `/attestation_fixation/xlsx` | `getAttestationFixationXlsx` |
| `GET` | `/attestation_subject_list/{p1}/pdf` | `getAttestationSubjectListByIdPdf` |
| `GET` | `/attestation_subject_list/{p1}/xlsx` | `getAttestationSubjectListByIdXlsx` |
| `GET` | `/attestation_subject_list/{p1}/{p2}/pdf` | `getAttestationSubjectListByIdByLoadPdf` |
| `GET` | `/attestation_subject_list/{p1}/{p2}/xlsx` | `getAttestationSubjectListByIdByLoadXlsx` |
| `GET` | `/avg_marks/json` | `getAvgMarksJson` |
| `GET` | `/avg_marks/xlsx` | `getAvgMarksXlsx` |
| `GET` | `/bag/admin/json` | `getBagAdminJson` |
| `GET` | `/bag/mentor/json` | `getBagMentorJson` |
| `GET` | `/bag/parent/json` | `getBagParentJson` |
| `GET` | `/certificate_marks/pdf` | `getCertificateMarksPdf` |
| `GET` | `/certificate_marks/xlsx` | `getCertificateMarksXlsx` |
| `GET` | `/certificate_numbers/pdf` | `getCertificateNumbersPdf` |
| `GET` | `/certificate_numbers/xlsx` | `getCertificateNumbersXlsx` |
| `GET` | `/certificates_book/xlsx` | `getCertificatesBookXlsx` |
| `GET` | `/consents/xlsx` | `getConsentsXlsx` |
| `GET` | `/control_form/xlsx` | `getControlFormXlsx` |
| `GET` | `/control_forms/xlsx` | `getControlFormsXlsx` |
| `POST` | `/digital_homeworks/xlsx` | `postDigitalHomeworksXlsx` |
| `GET` | `/distance_lesson_periods_report/json` | `getDistanceLessonPeriodsReportJson` |
| `GET` | `/distance_lesson_periods_report/xlsx` | `getDistanceLessonPeriodsReportXlsx` |
| `GET` | `/ec_calendar_plans/xlsx/{p1}` | `getEcCalendarPlansXlsxById` |
| `GET` | `/ec_control_forms/xlsx` | `getEcControlFormsXlsx` |
| `GET` | `/ec_lesson_plan/xlsx` | `getEcLessonPlanXlsx` |
| `GET` | `/education/json` | `getEducationJson` |
| `GET` | `/education/xlsx` | `getEducationXlsx` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/exam/xlsx` | `getExamXlsx` |
| `GET` | `/final_marks/json` | `getFinalMarksJson` |
| `GET` | `/final_marks/xlsx` | `getFinalMarksXlsx` |
| `GET` | `/final_marks/xlsx/info` | `getFinalMarksXlsxInfo` |
| `GET` | `/frdo_report/xlsx` | `getFrdoReportXlsx` |
| `GET` | `/homework_absence/xlsx` | `getHomeworkAbsenceXlsx` |
| `GET` | `/homeworks/xlsx` | `getHomeworksXlsx` |
| `GET` | `/homeworks_unfulfilled/xlsx` | `getHomeworksUnfulfilledXlsx` |
| `GET` | `/implementation_curriculum/json` | `getImplementationCurriculumJson` |
| `GET` | `/implementation_curriculum/xlsx` | `getImplementationCurriculumXlsx` |
| `GET` | `/journal_check/json` | `getJournalCheckJson` |
| `GET` | `/journal_check/xlsx` | `getJournalCheckXlsx` |
| `POST` | `/journals/export` | `postJournalsExport` |
| `GET` | `/journals/export/download/{p1}` | `getJournalsExportDownloadByFileUuid` |
| `GET` | `/journals/export/status/{p1}` | `getJournalsExportStatusByReportStatusId` |
| `GET` | `/journals/for_class` | `getJournalsForClass` |
| `POST` | `/journals/for_class` | `postJournalsForClass` |
| `PUT` | `/journals/for_class` | `putJournalsForClass` |
| `PATCH` | `/journals/for_class` | `patchJournalsForClass` |
| `DELETE` | `/journals/for_class` | `deleteJournalsForClass` |
| `HEAD` | `/journals/for_class` | `headJournalsForClass` |
| `OPTIONS` | `/journals/for_class` | `optionsJournalsForClass` |
| `GET` | `/journals/for_group` | `getJournalsForGroup` |
| `POST` | `/journals/for_group` | `postJournalsForGroup` |
| `PUT` | `/journals/for_group` | `putJournalsForGroup` |
| `PATCH` | `/journals/for_group` | `patchJournalsForGroup` |
| `DELETE` | `/journals/for_group` | `deleteJournalsForGroup` |
| `HEAD` | `/journals/for_group` | `headJournalsForGroup` |
| `OPTIONS` | `/journals/for_group` | `optionsJournalsForGroup` |
| `GET` | `/journals/gen_for_schools` | `getJournalsGenForSchools` |
| `POST` | `/journals/gen_for_schools` | `postJournalsGenForSchools` |
| `PUT` | `/journals/gen_for_schools` | `putJournalsGenForSchools` |
| `PATCH` | `/journals/gen_for_schools` | `patchJournalsGenForSchools` |
| `DELETE` | `/journals/gen_for_schools` | `deleteJournalsGenForSchools` |
| `HEAD` | `/journals/gen_for_schools` | `headJournalsGenForSchools` |
| `OPTIONS` | `/journals/gen_for_schools` | `optionsJournalsGenForSchools` |
| `GET` | `/lesson_plans/xlsx` | `getLessonPlansXlsx` |
| `GET` | `/lesson_programs/xlsx` | `getLessonProgramsXlsx` |
| `GET` | `/logs/xlsx` | `getLogsXlsx` |
| `GET` | `/mark_statement/xlsx` | `getMarkStatementXlsx` |
| `GET` | `/mark_test` | `getMarkTest` |
| `GET` | `/medal_commission_sheet` | `getMedalCommissionSheet` |
| `GET` | `/medal_commission_sheet/generation` | `getMedalCommissionSheetGeneration` |
| `GET` | `/medal_of_honor/generation` | `getMedalOfHonorGeneration` |
| `GET` | `/medal_of_honor/json` | `getMedalOfHonorJson` |
| `GET` | `/medal_of_honor/xlsx` | `getMedalOfHonorXlsx` |
| `GET` | `/missing/by_class_level/json` | `getMissingByClassLevelJson` |
| `GET` | `/missing/by_class_level/xlsx` | `getMissingByClassLevelXlsx` |
| `GET` | `/missing/by_class_unit/json` | `getMissingByClassUnitJson` |
| `GET` | `/missing/by_class_unit/xlsx` | `getMissingByClassUnitXlsx` |
| `GET` | `/missing/by_date/json` | `getMissingByDateJson` |
| `GET` | `/missing/by_date/xlsx` | `getMissingByDateXlsx` |
| `GET` | `/missing/by_student/json` | `getMissingByStudentJson` |
| `GET` | `/missing/by_student/xlsx` | `getMissingByStudentXlsx` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/new_progress/json` | `getNewProgressJson` |
| `POST` | `/offsite-events/export` | `postOffsiteEventsExport` |
| `GET` | `/offsite-events/export/download/{p1}` | `getOffsiteEventsExportDownloadByFileUuid` |
| `GET` | `/offsite-events/export/status/{p1}` | `getOffsiteEventsExportStatusByReportStatusId` |
| `GET` | `/olympiads/json` | `getOlympiadsJson` |
| `GET` | `/olympiads/xlsx` | `getOlympiadsXlsx` |
| `GET` | `/periods_filter` | `getPeriodsFilter` |
| `POST` | `/periods_filter` | `postPeriodsFilter` |
| `PUT` | `/periods_filter` | `putPeriodsFilter` |
| `PATCH` | `/periods_filter` | `patchPeriodsFilter` |
| `DELETE` | `/periods_filter` | `deletePeriodsFilter` |
| `HEAD` | `/periods_filter` | `headPeriodsFilter` |
| `OPTIONS` | `/periods_filter` | `optionsPeriodsFilter` |
| `GET` | `/preschool_present/json` | `getPreschoolPresentJson` |
| `GET` | `/preschool_present/xlsx` | `getPreschoolPresentXlsx` |
| `GET` | `/progress/json` | `getProgressJson` |
| `GET` | `/progress/xlsx` | `getProgressXlsx` |
| `POST` | `/progress_school/download/json` | `postProgressSchoolDownloadJson` |
| `POST` | `/progress_school/json` | `postProgressSchoolJson` |
| `POST` | `/progress_school/periods` | `postProgressSchoolPeriods` |
| `GET` | `/quality/json` | `getQualityJson` |
| `GET` | `/quality/xlsx` | `getQualityXlsx` |
| `GET` | `/reliable_school/change_marks` | `getReliableSchoolChangeMarks` |
| `GET` | `/reliable_school/change_marks/{p1}` | `getReliableSchoolChangeMarksById` |
| `GET` | `/reliable_school/schedule_change/json` | `getReliableSchoolScheduleChangeJson` |
| `GET` | `/reliable_school/schedule_count/json` | `getReliableSchoolScheduleCountJson` |
| `GET` | `/reliable_school/study_periods/json` | `getReliableSchoolStudyPeriodsJson` |
| `GET` | `/replacement/xlsx` | `getReplacementXlsx` |
| `GET` | `/report_offices_city/xlsx` | `getReportOfficesCityXlsx` |
| `GET` | `/report_offices_school/xlsx` | `getReportOfficesSchoolXlsx` |
| `GET` | `/requires_decisions/absence_teacher_marks` | `getRequiresDecisionsAbsenceTeacherMarks` |
| `POST` | `/requires_decisions/absence_teacher_marks` | `postRequiresDecisionsAbsenceTeacherMarks` |
| `PUT` | `/requires_decisions/absence_teacher_marks` | `putRequiresDecisionsAbsenceTeacherMarks` |
| `PATCH` | `/requires_decisions/absence_teacher_marks` | `patchRequiresDecisionsAbsenceTeacherMarks` |
| `DELETE` | `/requires_decisions/absence_teacher_marks` | `deleteRequiresDecisionsAbsenceTeacherMarks` |
| `HEAD` | `/requires_decisions/absence_teacher_marks` | `headRequiresDecisionsAbsenceTeacherMarks` |
| `OPTIONS` | `/requires_decisions/absence_teacher_marks` | `optionsRequiresDecisionsAbsenceTeacherMarks` |
| `GET` | `/requires_decisions/event_tem` | `getRequiresDecisionsEventTem` |
| `POST` | `/requires_decisions/event_tem` | `postRequiresDecisionsEventTem` |
| `PUT` | `/requires_decisions/event_tem` | `putRequiresDecisionsEventTem` |
| `PATCH` | `/requires_decisions/event_tem` | `patchRequiresDecisionsEventTem` |
| `DELETE` | `/requires_decisions/event_tem` | `deleteRequiresDecisionsEventTem` |
| `HEAD` | `/requires_decisions/event_tem` | `headRequiresDecisionsEventTem` |
| `OPTIONS` | `/requires_decisions/event_tem` | `optionsRequiresDecisionsEventTem` |
| `GET` | `/requires_decisions/group_without_final_marks` | `getRequiresDecisionsGroupWithoutFinalMarks` |
| `POST` | `/requires_decisions/group_without_final_marks` | `postRequiresDecisionsGroupWithoutFinalMarks` |
| `PUT` | `/requires_decisions/group_without_final_marks` | `putRequiresDecisionsGroupWithoutFinalMarks` |
| `PATCH` | `/requires_decisions/group_without_final_marks` | `patchRequiresDecisionsGroupWithoutFinalMarks` |
| `DELETE` | `/requires_decisions/group_without_final_marks` | `deleteRequiresDecisionsGroupWithoutFinalMarks` |
| `HEAD` | `/requires_decisions/group_without_final_marks` | `headRequiresDecisionsGroupWithoutFinalMarks` |
| `OPTIONS` | `/requires_decisions/group_without_final_marks` | `optionsRequiresDecisionsGroupWithoutFinalMarks` |
| `GET` | `/requires_decisions/undistributed_lessons` | `getRequiresDecisionsUndistributedLessons` |
| `POST` | `/requires_decisions/undistributed_lessons` | `postRequiresDecisionsUndistributedLessons` |
| `PUT` | `/requires_decisions/undistributed_lessons` | `putRequiresDecisionsUndistributedLessons` |
| `PATCH` | `/requires_decisions/undistributed_lessons` | `patchRequiresDecisionsUndistributedLessons` |
| `DELETE` | `/requires_decisions/undistributed_lessons` | `deleteRequiresDecisionsUndistributedLessons` |
| `HEAD` | `/requires_decisions/undistributed_lessons` | `headRequiresDecisionsUndistributedLessons` |
| `OPTIONS` | `/requires_decisions/undistributed_lessons` | `optionsRequiresDecisionsUndistributedLessons` |
| `GET` | `/schedules/rooms/xlsx` | `getSchedulesRoomsXlsx` |
| `GET` | `/schedules/several_teachers/xlsx` | `getSchedulesSeveralTeachersXlsx` |
| `GET` | `/schedules/students/xlsx` | `getSchedulesStudentsXlsx` |
| `GET` | `/schedules/teacher/xlsx` | `getSchedulesTeacherXlsx` |
| `GET` | `/schedules/xlsx` | `getSchedulesXlsx` |
| `GET` | `/student_journal/pdf` | `getStudentJournalPdf` |
| `GET` | `/students/xlsx` | `getStudentsXlsx` |
| `GET` | `/students_parents_list/xlsx` | `getStudentsParentsListXlsx` |
| `GET` | `/study_plan_full/pdf` | `getStudyPlanFullPdf` |
| `GET` | `/study_plan_full/xlsx` | `getStudyPlanFullXlsx` |
| `GET` | `/study_plan_full/xlsx/info` | `getStudyPlanFullXlsxInfo` |
| `GET` | `/study_plan_full/zip` | `getStudyPlanFullZip` |
| `POST` | `/study_plan_full/zip` | `postStudyPlanFullZip` |
| `PUT` | `/study_plan_full/zip` | `putStudyPlanFullZip` |
| `PATCH` | `/study_plan_full/zip` | `patchStudyPlanFullZip` |
| `DELETE` | `/study_plan_full/zip` | `deleteStudyPlanFullZip` |
| `HEAD` | `/study_plan_full/zip` | `headStudyPlanFullZip` |
| `OPTIONS` | `/study_plan_full/zip` | `optionsStudyPlanFullZip` |
| `GET` | `/teacher/json` | `getTeacherJson` |
| `GET` | `/teacher/xlsx` | `getTeacherXlsx` |
| `GET` | `/teachers_ext/json` | `getTeachersExtJson` |
| `GET` | `/teachers_ext/pdf` | `getTeachersExtPdf` |
| `GET` | `/teachers_ext/xlsx` | `getTeachersExtXlsx` |
| `GET` | `/test_lessons/pdf` | `getTestLessonsPdf` |
| `GET` | `/test_lessons/xlsx` | `getTestLessonsXlsx` |
| `GET` | `/ttl_settings/json` | `getTtlSettingsJson` |
| `GET` | `/ttl_settings/truncate` | `getTtlSettingsTruncate` |
| `PUT` | `/ttl_settings/update` | `putTtlSettingsUpdate` |
| `GET` | `/user_activity/json` | `getUserActivityJson` |
| `GET` | `/user_activity/last_sign_in` | `getUserActivityLastSignIn` |
| `GET` | `/user_activity/xlsx` | `getUserActivityXlsx` |

## ACLApi

База `aclPath`: школа: `/api/ej/acl/v1`; СПО: `/api/profeducation/acl/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/logged_in_date` | `getLoggedInDate` |
| `GET` | `/sessions` | `getSessions` |
| `POST` | `/sessions` | `postSessions` |
| `DELETE` | `/sessions` | `deleteSessions` |
| `GET` | `/system_messages` | `getSystemMessages` |
| `GET` | `/users` | `getUsers` |
| `POST` | `/users/{p1}/credentials` | `postUsersByUserIdCredentials` |

## AEApi

База `aePath` (школьная ветка): `/api/additional_education/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/ae_activity_types` | `getAeActivityTypes` |
| `GET` | `/ae_activity_types/{p1}` | `getAeActivityTypesById` |
| `GET` | `/ae_attendance_days_meta_data` | `getAeAttendanceDaysMetaData` |
| `GET` | `/ae_attendance_notifications` | `getAeAttendanceNotifications` |
| `POST` | `/ae_attendance_notifications` | `postAeAttendanceNotifications` |
| `POST` | `/ae_attendance_notifications/period` | `postAeAttendanceNotificationsPeriod` |
| `GET` | `/ae_attendance_notifications/{p1}` | `getAeAttendanceNotificationsById` |
| `PUT` | `/ae_attendance_notifications/{p1}` | `putAeAttendanceNotificationsById` |
| `DELETE` | `/ae_attendance_notifications/{p1}` | `deleteAeAttendanceNotificationsById` |
| `GET` | `/ae_attendance_sheet/by_group/{p1}` | `getAeAttendanceSheetByGroupById` |
| `GET` | `/ae_attendance_sheet/report_month` | `getAeAttendanceSheetReportMonth` |
| `POST` | `/ae_attendance_sheet/send` | `postAeAttendanceSheetSend` |
| `GET` | `/ae_attendance_sheet/status` | `getAeAttendanceSheetStatus` |
| `GET` | `/ae_attendance_sheet/sync_status` | `getAeAttendanceSheetSyncStatus` |
| `POST` | `/ae_attendance_transfer` | `postAeAttendanceTransfer` |
| `GET` | `/ae_attendance_transfer/dates` | `getAeAttendanceTransferDates` |
| `PUT` | `/ae_attendance_transfer/{p1}` | `putAeAttendanceTransferByTransferId` |
| `DELETE` | `/ae_attendance_transfer/{p1}` | `deleteAeAttendanceTransferByTransferId` |
| `GET` | `/ae_attendances` | `getAeAttendances` |
| `POST` | `/ae_attendances` | `postAeAttendances` |
| `POST` | `/ae_attendances/period` | `postAeAttendancesPeriod` |
| `GET` | `/ae_attendances/{p1}` | `getAeAttendancesById` |
| `PUT` | `/ae_attendances/{p1}` | `putAeAttendancesById` |
| `DELETE` | `/ae_attendances/{p1}` | `deleteAeAttendancesById` |
| `GET` | `/ae_attestation_period_schedules` | `getAeAttestationPeriodSchedules` |
| `POST` | `/ae_attestation_period_schedules` | `postAeAttestationPeriodSchedules` |
| `POST` | `/ae_attestation_period_schedules/create_with_periods` | `postAeAttestationPeriodSchedulesCreateWithPeriods` |
| `GET` | `/ae_attestation_period_schedules/{p1}` | `getAeAttestationPeriodSchedulesById` |
| `PUT` | `/ae_attestation_period_schedules/{p1}` | `putAeAttestationPeriodSchedulesById` |
| `DELETE` | `/ae_attestation_period_schedules/{p1}` | `deleteAeAttestationPeriodSchedulesById` |
| `GET` | `/ae_attestation_periods` | `getAeAttestationPeriods` |
| `POST` | `/ae_attestation_periods` | `postAeAttestationPeriods` |
| `GET` | `/ae_attestation_periods/{p1}` | `getAeAttestationPeriodsById` |
| `PUT` | `/ae_attestation_periods/{p1}` | `putAeAttestationPeriodsById` |
| `DELETE` | `/ae_attestation_periods/{p1}` | `deleteAeAttestationPeriodsById` |
| `GET` | `/ae_child_association` | `getAeChildAssociation` |
| `POST` | `/ae_child_association` | `postAeChildAssociation` |
| `GET` | `/ae_child_association/{p1}` | `getAeChildAssociationById` |
| `PUT` | `/ae_child_association/{p1}` | `putAeChildAssociationById` |
| `DELETE` | `/ae_child_association/{p1}` | `deleteAeChildAssociationById` |
| `GET` | `/ae_control_form_kit_templates` | `getAeControlFormKitTemplates` |
| `POST` | `/ae_control_form_kit_templates` | `postAeControlFormKitTemplates` |
| `GET` | `/ae_control_form_kit_templates/{p1}` | `getAeControlFormKitTemplatesById` |
| `PUT` | `/ae_control_form_kit_templates/{p1}` | `putAeControlFormKitTemplatesById` |
| `DELETE` | `/ae_control_form_kit_templates/{p1}` | `deleteAeControlFormKitTemplatesById` |
| `GET` | `/ae_control_forms` | `getAeControlForms` |
| `POST` | `/ae_control_forms` | `postAeControlForms` |
| `GET` | `/ae_control_forms/{p1}` | `getAeControlFormsById` |
| `PUT` | `/ae_control_forms/{p1}` | `putAeControlFormsById` |
| `DELETE` | `/ae_control_forms/{p1}` | `deleteAeControlFormsById` |
| `GET` | `/ae_course_calendar_plans` | `getAeCourseCalendarPlans` |
| `POST` | `/ae_course_calendar_plans` | `postAeCourseCalendarPlans` |
| `POST` | `/ae_course_calendar_plans/fix` | `postAeCourseCalendarPlansFix` |
| `GET` | `/ae_course_calendar_plans/{p1}` | `getAeCourseCalendarPlansById` |
| `DELETE` | `/ae_course_calendar_plans/{p1}` | `deleteAeCourseCalendarPlansById` |
| `POST` | `/ae_course_calendar_plans/{p1}/finish` | `postAeCourseCalendarPlansByIdFinish` |
| `POST` | `/ae_course_calendar_plans/{p1}/recalc` | `postAeCourseCalendarPlansByIdRecalc` |
| `GET` | `/ae_course_lesson_plan` | `getAeCourseLessonPlan` |
| `POST` | `/ae_course_lesson_plan` | `postAeCourseLessonPlan` |
| `PUT` | `/ae_course_lesson_plan/lessons/{p1}` | `putAeCourseLessonPlanLessonsById` |
| `GET` | `/ae_course_lesson_plan/{p1}` | `getAeCourseLessonPlanById` |
| `PUT` | `/ae_course_lesson_plan/{p1}` | `putAeCourseLessonPlanById` |
| `DELETE` | `/ae_course_lesson_plan/{p1}` | `deleteAeCourseLessonPlanById` |
| `POST` | `/ae_course_lesson_plan/{p1}/parse` | `postAeCourseLessonPlanByIdParse` |
| `GET` | `/ae_education_durations` | `getAeEducationDurations` |
| `GET` | `/ae_education_levels` | `getAeEducationLevels` |
| `GET` | `/ae_education_levels/{p1}` | `getAeEducationLevelsById` |
| `GET` | `/ae_fake_groups` | `getAeFakeGroups` |
| `POST` | `/ae_fake_groups` | `postAeFakeGroups` |
| `GET` | `/ae_fake_groups/{p1}` | `getAeFakeGroupsById` |
| `PUT` | `/ae_fake_groups/{p1}` | `putAeFakeGroupsById` |
| `DELETE` | `/ae_fake_groups/{p1}` | `deleteAeFakeGroupsById` |
| `GET` | `/ae_fields` | `getAeFields` |
| `GET` | `/ae_final_marks` | `getAeFinalMarks` |
| `POST` | `/ae_final_marks` | `postAeFinalMarks` |
| `GET` | `/ae_final_marks/{p1}` | `getAeFinalMarksById` |
| `PUT` | `/ae_final_marks/{p1}` | `putAeFinalMarksById` |
| `DELETE` | `/ae_final_marks/{p1}` | `deleteAeFinalMarksById` |
| `GET` | `/ae_groups` | `getAeGroups` |
| `PUT` | `/ae_groups/sync_schedule` | `putAeGroupsSyncSchedule` |
| `GET` | `/ae_groups/{p1}` | `getAeGroupsById` |
| `PUT` | `/ae_groups/{p1}` | `putAeGroupsById` |
| `GET` | `/ae_homework_changelogs` | `getAeHomeworkChangelogs` |
| `GET` | `/ae_homeworks` | `getAeHomeworks` |
| `POST` | `/ae_homeworks` | `postAeHomeworks` |
| `GET` | `/ae_homeworks/{p1}` | `getAeHomeworksById` |
| `PUT` | `/ae_homeworks/{p1}` | `putAeHomeworksById` |
| `DELETE` | `/ae_homeworks/{p1}` | `deleteAeHomeworksById` |
| `DELETE` | `/ae_homeworks/{p1}/forever` | `deleteAeHomeworksByIdForever` |
| `GET` | `/ae_homeworks/{p1}/restore` | `getAeHomeworksByIdRestore` |
| `POST` | `/ae_leave_group_notifications` | `postAeLeaveGroupNotifications` |
| `GET` | `/ae_lesson_item_evaluations` | `getAeLessonItemEvaluations` |
| `POST` | `/ae_lesson_item_evaluations` | `postAeLessonItemEvaluations` |
| `GET` | `/ae_lesson_plans` | `getAeLessonPlans` |
| `POST` | `/ae_lesson_plans` | `postAeLessonPlans` |
| `GET` | `/ae_lesson_plans/{p1}` | `getAeLessonPlansById` |
| `PUT` | `/ae_lesson_plans/{p1}` | `putAeLessonPlansById` |
| `DELETE` | `/ae_lesson_plans/{p1}` | `deleteAeLessonPlansById` |
| `GET` | `/ae_lessons` | `getAeLessons` |
| `POST` | `/ae_lessons` | `postAeLessons` |
| `GET` | `/ae_lessons/{p1}` | `getAeLessonsById` |
| `PUT` | `/ae_lessons/{p1}` | `putAeLessonsById` |
| `DELETE` | `/ae_lessons/{p1}` | `deleteAeLessonsById` |
| `GET` | `/ae_marks` | `getAeMarks` |
| `POST` | `/ae_marks` | `postAeMarks` |
| `GET` | `/ae_marks/{p1}` | `getAeMarksById` |
| `PUT` | `/ae_marks/{p1}` | `putAeMarksById` |
| `DELETE` | `/ae_marks/{p1}` | `deleteAeMarksById` |
| `GET` | `/ae_marks/{p1}/restore` | `getAeMarksByIdRestore` |
| `GET` | `/ae_parallel_curricula` | `getAeParallelCurricula` |
| `POST` | `/ae_parallel_curricula` | `postAeParallelCurricula` |
| `GET` | `/ae_parallel_curricula/{p1}` | `getAeParallelCurriculaById` |
| `PUT` | `/ae_parallel_curricula/{p1}` | `putAeParallelCurriculaById` |
| `DELETE` | `/ae_parallel_curricula/{p1}` | `deleteAeParallelCurriculaById` |
| `GET` | `/ae_period_schedules` | `getAePeriodSchedules` |
| `POST` | `/ae_period_schedules` | `postAePeriodSchedules` |
| `GET` | `/ae_period_schedules/{p1}` | `getAePeriodSchedulesById` |
| `PUT` | `/ae_period_schedules/{p1}` | `putAePeriodSchedulesById` |
| `DELETE` | `/ae_period_schedules/{p1}` | `deleteAePeriodSchedulesById` |
| `POST` | `/ae_period_schedules/{p1}/ae_periods` | `postAePeriodSchedulesByIdAePeriods` |
| `PUT` | `/ae_period_schedules/{p1}/ae_periods/{p2}` | `putAePeriodSchedulesByIdAePeriodsByAePeriodId` |
| `DELETE` | `/ae_period_schedules/{p1}/ae_periods/{p2}` | `deleteAePeriodSchedulesByIdAePeriodsByAePeriodId` |
| `POST` | `/ae_period_schedules/{p1}/copy` | `postAePeriodSchedulesByIdCopy` |
| `GET` | `/ae_periods` | `getAePeriods` |
| `GET` | `/ae_periods/{p1}` | `getAePeriodsById` |
| `GET` | `/ae_planned_weekly_load` | `getAePlannedWeeklyLoad` |
| `GET` | `/ae_profiles` | `getAeProfiles` |
| `GET` | `/ae_profiles/{p1}` | `getAeProfilesById` |
| `GET` | `/ae_programs` | `getAePrograms` |
| `POST` | `/ae_programs` | `postAePrograms` |
| `GET` | `/ae_programs/{p1}` | `getAeProgramsById` |
| `PUT` | `/ae_programs/{p1}` | `putAeProgramsById` |
| `DELETE` | `/ae_programs/{p1}` | `deleteAeProgramsById` |
| `GET` | `/ae_schedule_item_comments` | `getAeScheduleItemComments` |
| `POST` | `/ae_schedule_item_comments` | `postAeScheduleItemComments` |
| `GET` | `/ae_schedule_item_comments/{p1}` | `getAeScheduleItemCommentsById` |
| `PUT` | `/ae_schedule_item_comments/{p1}` | `putAeScheduleItemCommentsById` |
| `DELETE` | `/ae_schedule_item_comments/{p1}` | `deleteAeScheduleItemCommentsById` |
| `GET` | `/ae_schedule_items` | `getAeScheduleItems` |
| `POST` | `/ae_schedule_items` | `postAeScheduleItems` |
| `GET` | `/ae_schedule_items/nearby` | `getAeScheduleItemsNearby` |
| `GET` | `/ae_schedule_items/{p1}` | `getAeScheduleItemsById` |
| `PUT` | `/ae_schedule_items/{p1}` | `putAeScheduleItemsById` |
| `DELETE` | `/ae_schedule_items/{p1}` | `deleteAeScheduleItemsById` |
| `GET` | `/ae_schedules` | `getAeSchedules` |
| `POST` | `/ae_schedules` | `postAeSchedules` |
| `DELETE` | `/ae_schedules` | `deleteAeSchedules` |
| `GET` | `/ae_schedules/{p1}` | `getAeSchedulesById` |
| `PUT` | `/ae_schedules/{p1}` | `putAeSchedulesById` |
| `DELETE` | `/ae_schedules/{p1}` | `deleteAeSchedulesById` |
| `PUT` | `/ae_schedules/{p1}/copy` | `putAeSchedulesByIdCopy` |
| `POST` | `/ae_student_absence` | `postAeStudentAbsence` |
| `PUT` | `/ae_student_absence/{p1}` | `putAeStudentAbsenceByAeStudentAbsenceId` |
| `DELETE` | `/ae_student_absence/{p1}` | `deleteAeStudentAbsenceByAeStudentAbsenceId` |
| `GET` | `/ae_student_homeworks` | `getAeStudentHomeworks` |
| `GET` | `/ae_student_homeworks/{p1}` | `getAeStudentHomeworksById` |
| `PUT` | `/ae_student_homeworks/{p1}` | `putAeStudentHomeworksById` |
| `GET` | `/ae_subjects` | `getAeSubjects` |
| `GET` | `/ae_subjects/{p1}` | `getAeSubjectsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/profile_to_ae_groups` | `getProfileToAeGroups` |
| `PUT` | `/profile_to_ae_groups` | `putProfileToAeGroups` |

## AeReportApi

База `aeReportPath`: школа: `/api/ae/report_api/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/report/ae_journals/for_group/xlsx` | `postReportAeJournalsForGroupXlsx` |
| `POST` | `/report/ae_journals/for_school/xlsx` | `postReportAeJournalsForSchoolXlsx` |
| `GET` | `/report/cleanup` | `getReportCleanup` |
| `GET` | `/report/download/{p1}` | `getReportDownloadByFileId` |
| `GET` | `/report/status/{p1}` | `getReportStatusByFileId` |
| `POST` | `/report/students_ae_groups/xlsx` | `postReportStudentsAeGroupsXlsx` |

## AttachmentsApi

База `attachmentsPath`: школа: `/api/ej/attachments/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/files/by_lesson_task` | `getFilesByLessonTask` |
| `POST` | `/files/by_lesson_task/{p1}` | `postFilesByLessonTaskByLessonTaskId` |
| `POST` | `/files/by_lesson_task/{p1}/storage_access` | `postFilesByLessonTaskByLessonTaskIdStorageAccess` |
| `GET` | `/files/by_student_work/{p1}` | `getFilesByStudentWorkByStudentWorkId` |
| `POST` | `/files/by_student_work/{p1}` | `postFilesByStudentWorkByStudentWorkId` |
| `PUT` | `/files/by_student_work/{p1}` | `putFilesByStudentWorkByStudentWorkId` |
| `DELETE` | `/files/by_student_work/{p1}/edition/{p2}` | `deleteFilesByStudentWorkByStudentWorkIdEditionByFileUuid` |
| `GET` | `/files/by_student_work/{p1}/originals` | `getFilesByStudentWorkByStudentWorkIdOriginals` |
| `POST` | `/files/by_student_work/{p1}/storage_access` | `postFilesByStudentWorkByStudentWorkIdStorageAccess` |
| `POST` | `/lesson_task` | `postLessonTask` |
| `GET` | `/lesson_task/by_lesson` | `getLessonTaskByLesson` |
| `POST` | `/mark/by_student_work/{p1}` | `postMarkByStudentWorkByStudentWorkId` |
| `POST` | `/student_work` | `postStudentWork` |
| `POST` | `/student_work/by_marks` | `postStudentWorkByMarks` |
| `POST` | `/student_work/registry` | `postStudentWorkRegistry` |
| `GET` | `/student_work/work-types` | `getStudentWorkWorkTypes` |
| `PUT` | `/student_work/{p1}/variant` | `putStudentWorkByStudentWorkIdVariant` |

## AupdApi

База `aupdPath`: школа: `/api/aupd`; СПО: `/api/aupd`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/dict/v1/globalRoles` | `getDictV1GlobalRoles` |
| `GET` | `/dict/v1/localRoles` | `getDictV1LocalRoles` |
| `GET` | `/dict/v1/subsystems` | `getDictV1Subsystems` |
| `GET` | `/token/v1/token` | `getTokenV1Token` |
| `GET` | `/v1/allSubsystems/` | `getV1AllSubsystems` |
| `POST` | `/v1/auth/authentorizeUserForMobile` | `postV1AuthAuthentorizeUserForMobile` |
| `GET` | `/v1/device/notification/{p1}` | `getV1DeviceNotificationByState` |
| `GET` | `/v1/device/user` | `getV1DeviceUser` |
| `POST` | `/v1/device/user` | `postV1DeviceUser` |
| `PUT` | `/v1/device/user` | `putV1DeviceUser` |
| `GET` | `/v1/device/user/{p1}` | `getV1DeviceUserById` |
| `DELETE` | `/v1/device/user/{p1}` | `deleteV1DeviceUserById` |
| `GET` | `/v1/getCurrentUserRoles` | `getV1GetCurrentUserRoles` |
| `POST` | `/v1/local-users` | `postV1LocalUsers` |
| `GET` | `/v1/local-users/block-status` | `getV1LocalUsersBlockStatus` |
| `PATCH` | `/v1/local-users/change-block-status` | `patchV1LocalUsersChangeBlockStatus` |
| `PUT` | `/v1/local-users/password` | `putV1LocalUsersPassword` |
| `GET` | `/v1/local-users/{p1}` | `getV1LocalUsersByPersonId` |
| `DELETE` | `/v1/local-users/{p1}` | `deleteV1LocalUsersById` |
| `GET` | `/v1/locale/roles/subsystem/{p1}` | `getV1LocaleRolesSubsystemById` |
| `GET` | `/v1/menu` | `getV1Menu` |
| `GET` | `/v1/nsi/organisations` | `getV1NsiOrganisations` |
| `GET` | `/v1/oauth/userinfo` | `getV1OauthUserinfo` |
| `GET` | `/v1/oauth/userinfo/agent` | `getV1OauthUserinfoAgent` |
| `GET` | `/v1/oauth/userinfo/agent/{p1}` | `getV1OauthUserinfoAgentByPersonId` |
| `GET` | `/v1/oauth/userinfo/children` | `getV1OauthUserinfoChildren` |
| `GET` | `/v1/oauth/userinfo/children/{p1}` | `getV1OauthUserinfoChildrenByPersonId` |
| `GET` | `/v1/oauth/{p1}/authorize` | `getV1OauthByIdAuthorize` |
| `GET` | `/v1/person` | `getV1Person` |
| `POST` | `/v1/qr/intention` | `postV1QrIntention` |
| `POST` | `/v1/regional/authorize` | `postV1RegionalAuthorize` |
| `GET` | `/v1/roles/allGlobal/` | `getV1RolesAllGlobal` |
| `GET` | `/v1/roles/check-user/{p1}` | `getV1RolesCheckUserById` |
| `GET` | `/v1/roles/global/` | `getV1RolesGlobal` |
| `GET` | `/v1/roles/global/locale/subsystem` | `getV1RolesGlobalLocaleSubsystem` |
| `GET` | `/v1/roles/global/user` | `getV1RolesGlobalUser` |
| `GET` | `/v1/roles/grouped` | `getV1RolesGrouped` |
| `GET` | `/v1/session/{p1}` | `getV1SessionById` |
| `POST` | `/v1/sessions` | `postV1Sessions` |
| `GET` | `/v1/token/public/key` | `getV1TokenPublicKey` |
| `GET` | `/v1/token/{p1}/test` | `getV1TokenBySubsystemTest` |
| `GET` | `/v1/user/childrens` | `getV1UserChildrens` |
| `GET` | `/v1/user/contacts` | `getV1UserContacts` |
| `GET` | `/v1/user/fullinfo` | `getV1UserFullinfo` |
| `GET` | `/v1/user/fullinfo/{p1}` | `getV1UserFullinfoByUserId` |
| `GET` | `/v1/users` | `getV1Users` |
| `GET` | `/v1/users/role/info` | `getV1UsersRoleInfo` |
| `POST` | `/v1/users/update` | `postV1UsersUpdate` |
| `GET` | `/v1/wifi/user/authorize` | `getV1WifiUserAuthorize` |
| `POST` | `/v1/{p1}/import-users` | `postV1ByAuthIdImportUsers` |
| `POST` | `/v2/auth/authenticateUserByPin` | `postV2AuthAuthenticateUserByPin` |
| `POST` | `/v2/external-partners/account-linking/{p1}` | `postV2ExternalPartnersAccountLinkingByExtId` |
| `GET` | `/v2/external-partners/auth-for-vk-id` | `getV2ExternalPartnersAuthForVkId` |
| `GET` | `/v2/external-partners/auth_for_vk_user` | `getV2ExternalPartnersAuthForVkUser` |
| `GET` | `/v2/external-partners/check-for-max-user` | `getV2ExternalPartnersCheckForMaxUser` |
| `GET` | `/v2/external-partners/check-for-vk-id` | `getV2ExternalPartnersCheckForVkId` |
| `GET` | `/v2/external-partners/check-for-vk-user` | `getV2ExternalPartnersCheckForVkUser` |
| `POST` | `/v2/external-partners/generate-token` | `postV2ExternalPartnersGenerateToken` |
| `GET` | `/v2/external-partners/list` | `getV2ExternalPartnersList` |
| `GET` | `/v2/external-partners/register-vk-id` | `getV2ExternalPartnersRegisterVkId` |
| `DELETE` | `/v2/external-partners/{p1}` | `deleteV2ExternalPartnersById` |
| `POST` | `/v2/oauth/token` | `postV2OauthToken` |
| `GET` | `/v2/pin` | `getV2Pin` |
| `POST` | `/v2/pin` | `postV2Pin` |
| `GET` | `/v2/redirect` | `getV2Redirect` |
| `POST` | `/v2/roles/roles-info` | `postV2RolesRolesInfo` |
| `POST` | `/v2/save_choice` | `postV2SaveChoice` |
| `GET` | `/v2/sorted` | `getV2Sorted` |
| `PUT` | `/v2/sorted` | `putV2Sorted` |
| `GET` | `/v2/token/refresh` | `getV2TokenRefresh` |
| `GET` | `/v2/token/revoke` | `getV2TokenRevoke` |
| `GET` | `/v2/token/test` | `getV2TokenTest` |
| `POST` | `/v3/auth/authenticateUserByPin` | `postV3AuthAuthenticateUserByPin` |
| `PUT` | `/v3/auth/create-child` | `putV3AuthCreateChild` |
| `POST` | `/v3/auth/generate-login` | `postV3AuthGenerateLogin` |
| `GET` | `/v3/auth/logout` | `getV3AuthLogout` |
| `GET` | `/v3/auth/rights/{p1}` | `getV3AuthRightsBySsoId` |
| `POST` | `/v3/auth/set-child-password` | `postV3AuthSetChildPassword` |
| `GET` | `/v3/auth/token` | `getV3AuthToken` |
| `POST` | `/v3/auth/{p1}/auth` | `postV3AuthByAuthIdAuth` |
| `GET` | `/v3/auth/{p1}/callback` | `getV3AuthByAuthIdCallback` |
| `GET` | `/v3/auth/{p1}/get-ids` | `getV3AuthByAuthIdGetIds` |
| `GET` | `/v3/auth/{p1}/get-info` | `getV3AuthByAuthIdGetInfo` |
| `GET` | `/v3/auth/{p1}/linking` | `getV3AuthByAuthIdLinking` |
| `DELETE` | `/v3/auth/{p1}/linking` | `deleteV3AuthByAuthIdLinking` |
| `GET` | `/v3/auth/{p1}/login` | `getV3AuthByAuthIdLogin` |
| `POST` | `/v3/auth/{p1}/token` | `postV3AuthByAuthIdToken` |
| `GET` | `/v3/auth/{p1}/validate-token` | `getV3AuthByAuthIdValidateToken` |
| `GET` | `/v3/auth/{p1}/validate-user` | `getV3AuthByAuthIdValidateUser` |
| `GET` | `/v3/invite-agent` | `getV3InviteAgent` |
| `POST` | `/v3/max/send-code` | `postV3MaxSendCode` |
| `POST` | `/v3/max/send-phone` | `postV3MaxSendPhone` |
| `GET` | `/v3/pin` | `getV3Pin` |
| `POST` | `/v3/pin` | `postV3Pin` |
| `GET` | `/v3/redir` | `getV3Redir` |
| `POST` | `/v3/token/refresh` | `postV3TokenRefresh` |
| `POST` | `/v3/token/revoke` | `postV3TokenRevoke` |
| `POST` | `/v3/user/register` | `postV3UserRegister` |
| `POST` | `/v3/user/{p1}/revokeTokens` | `postV3UserByUserIdRevokeTokens` |
| `GET` | `/v3/userinfo` | `getV3Userinfo` |

## AutoScheduleApi

База `autoSchedulePath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/check` | `postCheck` |
| `GET` | `/check/sessions/{p1}/classes_without_bells_timetables` | `getCheckSessionsBySessionIdClassesWithoutBellsTimetables` |
| `GET` | `/check/sessions/{p1}/groups_without_loads` | `getCheckSessionsBySessionIdGroupsWithoutLoads` |
| `GET` | `/check/sessions/{p1}/groups_without_students` | `getCheckSessionsBySessionIdGroupsWithoutStudents` |
| `POST` | `/check/sessions/{p1}/recheck` | `postCheckSessionsBySessionIdRecheck` |
| `GET` | `/check/sessions/{p1}/students_without_curricula` | `getCheckSessionsBySessionIdStudentsWithoutCurricula` |
| `GET` | `/check/sessions/{p1}/teachers_without_loads` | `getCheckSessionsBySessionIdTeachersWithoutLoads` |
| `GET` | `/check/sessions/{p1}/teachers_without_rooms` | `getCheckSessionsBySessionIdTeachersWithoutRooms` |
| `GET` | `/sessions/{p1}` | `getSessionsBySessionId` |
| `DELETE` | `/sessions/{p1}` | `deleteSessionsBySessionId` |
| `POST` | `/sessions/{p1}/apply` | `postSessionsBySessionIdApply` |
| `POST` | `/sessions/{p1}/generate` | `postSessionsBySessionIdGenerate` |
| `POST` | `/sessions/{p1}/reject` | `postSessionsBySessionIdReject` |
| `PATCH` | `/sessions/{p1}/viewed` | `patchSessionsBySessionIdViewed` |
| `GET` | `/status` | `getStatus` |

## AutoScheduleSpoApi

База `autoScheduleSpoPath` (СПО): **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/check` | `postCheck` |
| `GET` | `/check/sessions/{p1}/classesWithoutBellsTimetables` | `getCheckSessionsBySessionIdClassesWithoutBellsTimetables` |
| `GET` | `/check/sessions/{p1}/groupsWithoutLoads` | `getCheckSessionsBySessionIdGroupsWithoutLoads` |
| `GET` | `/check/sessions/{p1}/groupsWithoutStudents` | `getCheckSessionsBySessionIdGroupsWithoutStudents` |
| `GET` | `/check/sessions/{p1}/groupsWithoutTeachers` | `getCheckSessionsBySessionIdGroupsWithoutTeachers` |
| `POST` | `/check/sessions/{p1}/recheck` | `postCheckSessionsBySessionIdRecheck` |
| `GET` | `/check/sessions/{p1}/studentsWithoutCurricula` | `getCheckSessionsBySessionIdStudentsWithoutCurricula` |
| `GET` | `/check/sessions/{p1}/teachersWithoutLoads` | `getCheckSessionsBySessionIdTeachersWithoutLoads` |
| `GET` | `/check/sessions/{p1}/teachersWithoutRooms` | `getCheckSessionsBySessionIdTeachersWithoutRooms` |
| `GET` | `/sessions/{p1}` | `getSessionsBySessionId` |
| `DELETE` | `/sessions/{p1}` | `deleteSessionsBySessionId` |
| `POST` | `/sessions/{p1}/apply` | `postSessionsBySessionIdApply` |
| `POST` | `/sessions/{p1}/generate` | `postSessionsBySessionIdGenerate` |
| `GET` | `/sessions/{p1}/generatedSchedule` | `getSessionsBySessionIdGeneratedSchedule` |
| `GET` | `/sessions/{p1}/generatedScheduleScope` | `getSessionsBySessionIdGeneratedScheduleScope` |
| `POST` | `/sessions/{p1}/reject` | `postSessionsBySessionIdReject` |
| `PATCH` | `/sessions/{p1}/viewed` | `patchSessionsBySessionIdViewed` |
| `GET` | `/status` | `getStatus` |

## ChatSferumApi

База `chatSferumPath`: школа: `/api/chat_sferum/v1`; СПО: `/api/chat_sferum/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/api/account/add` | `postApiAccountAdd` |
| `GET` | `/api/account/chat/{p1}` | `getApiAccountChatById` |
| `POST` | `/api/account/delete` | `postApiAccountDelete` |
| `GET` | `/api/account/last_notification` | `getApiAccountLastNotification` |
| `POST` | `/api/account/notify` | `postApiAccountNotify` |
| `GET` | `/api/account/participant/{p1}` | `getApiAccountParticipantById` |
| `GET` | `/api/account/{p1}` | `getApiAccountById` |
| `POST` | `/api/authorize` | `postApiAuthorize` |
| `POST` | `/api/eo/create` | `postApiEoCreate` |
| `POST` | `/api/eo/create_chat` | `postApiEoCreateChat` |
| `POST` | `/api/eo/token` | `postApiEoToken` |
| `GET` | `/api/eo/{p1}` | `getApiEoById` |
| `POST` | `/api/statistics/created_chats` | `postApiStatisticsCreatedChats` |
| `GET` | `/api/statistics/queue` | `getApiStatisticsQueue` |
| `POST` | `/chat/create` | `postChatCreate` |
| `GET` | `/chat/link/{p1}` | `getChatLinkById` |
| `POST` | `/chat/status` | `postChatStatus` |

## ClassmateApi

База `classmatePath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/dict/buildings` | `getDictBuildings` |
| `GET` | `/dict/class_levels` | `getDictClassLevels` |
| `GET` | `/dict/class_units` | `getDictClassUnits` |
| `GET` | `/dict/classes` | `getDictClasses` |
| `GET` | `/dict/districts` | `getDictDistricts` |
| `GET` | `/dict/file_types` | `getDictFileTypes` |
| `GET` | `/dict/incident_states` | `getDictIncidentStates` |
| `GET` | `/dict/incident_statuses` | `getDictIncidentStatuses` |
| `GET` | `/dict/organizations` | `getDictOrganizations` |
| `GET` | `/dict/schools` | `getDictSchools` |
| `GET` | `/dict/student_profiles` | `getDictStudentProfiles` |
| `POST` | `/file/external` | `postFileExternal` |
| `POST` | `/file/internal` | `postFileInternal` |
| `GET` | `/file/internal/download/{p1}` | `getFileInternalDownloadByInternalFileId` |
| `GET` | `/file/internal/{p1}` | `getFileInternalByInternalFileId` |
| `PATCH` | `/isc/attachment/{p1}` | `patchIscAttachmentByAttachmentId` |
| `DELETE` | `/isc/attachment/{p1}` | `deleteIscAttachmentByAttachmentId` |
| `POST` | `/isc/incident` | `postIscIncident` |
| `PATCH` | `/isc/incident/attachment/{p1}` | `patchIscIncidentAttachmentByIncidentId` |
| `PATCH` | `/isc/incident/close/{p1}` | `patchIscIncidentCloseByIncidentId` |
| `POST` | `/isc/incident/count` | `postIscIncidentCount` |
| `GET` | `/isc/incident/exist/{p1}` | `getIscIncidentExistByPersonId` |
| `POST` | `/isc/incident/preventions/{p1}` | `postIscIncidentPreventionsByIncidentId` |
| `PATCH` | `/isc/incident/preventions/{p1}` | `patchIscIncidentPreventionsByIncidentPreventionId` |
| `POST` | `/isc/incident/search` | `postIscIncidentSearch` |
| `GET` | `/isc/incident/{p1}` | `getIscIncidentByIncidentId` |
| `PATCH` | `/isc/incident/{p1}` | `patchIscIncidentByIncidentId` |
| `POST` | `/isc/incident/{p1}/criteria` | `postIscIncidentByIncidentIdCriteria` |
| `PUT` | `/isc/incident_criteria/{p1}` | `putIscIncidentCriteriaByIncidentCriteriaId` |
| `DELETE` | `/isc/incident_criteria/{p1}` | `deleteIscIncidentCriteriaByIncidentCriteriaId` |

## ConsentsApi

База `consentsPath`: школа: `/api/consents`; СПО: `/api/consents`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/consent_scan` | `postConsentScan` |
| `GET` | `/consents` | `getConsents` |
| `GET` | `/consents/count` | `getConsentsCount` |
| `POST` | `/parent_consent_status` | `postParentConsentStatus` |
| `GET` | `/permission_status` | `getPermissionStatus` |
| `POST` | `/teacher_consent_status` | `postTeacherConsentStatus` |

## DraftsApi

База `draftsPath`: школа: `/api/ej/drafts/v1`; СПО: `/api/profeducation/drafts/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/{p1}` | `getByEntityId` |
| `PUT` | `/{p1}` | `putByEntityId` |
| `DELETE` | `/{p1}` | `deleteByEntityId` |

## ECApi

База `ecPath` (школьная ветка): `/api/ej/ec/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/ec_activity` | `getEcActivity` |
| `POST` | `/ec_activity` | `postEcActivity` |
| `GET` | `/ec_activity/{p1}` | `getEcActivityById` |
| `PUT` | `/ec_activity/{p1}` | `putEcActivityById` |
| `DELETE` | `/ec_activity/{p1}` | `deleteEcActivityById` |
| `POST` | `/ec_activity/{p1}/copy` | `postEcActivityByIdCopy` |
| `GET` | `/ec_activity_category` | `getEcActivityCategory` |
| `GET` | `/ec_attendance_days_meta_data` | `getEcAttendanceDaysMetaData` |
| `GET` | `/ec_attendance_notifications` | `getEcAttendanceNotifications` |
| `POST` | `/ec_attendance_notifications` | `postEcAttendanceNotifications` |
| `POST` | `/ec_attendance_notifications/period` | `postEcAttendanceNotificationsPeriod` |
| `GET` | `/ec_attendance_notifications/{p1}` | `getEcAttendanceNotificationsById` |
| `PUT` | `/ec_attendance_notifications/{p1}` | `putEcAttendanceNotificationsById` |
| `DELETE` | `/ec_attendance_notifications/{p1}` | `deleteEcAttendanceNotificationsById` |
| `GET` | `/ec_attendances` | `getEcAttendances` |
| `POST` | `/ec_attendances` | `postEcAttendances` |
| `GET` | `/ec_attendances/{p1}` | `getEcAttendancesById` |
| `PUT` | `/ec_attendances/{p1}` | `putEcAttendancesById` |
| `DELETE` | `/ec_attendances/{p1}` | `deleteEcAttendancesById` |
| `GET` | `/ec_control_forms` | `getEcControlForms` |
| `POST` | `/ec_control_forms` | `postEcControlForms` |
| `GET` | `/ec_control_forms/{p1}` | `getEcControlFormsById` |
| `PUT` | `/ec_control_forms/{p1}` | `putEcControlFormsById` |
| `DELETE` | `/ec_control_forms/{p1}` | `deleteEcControlFormsById` |
| `GET` | `/ec_course_calendar_plan` | `getEcCourseCalendarPlan` |
| `POST` | `/ec_course_calendar_plan` | `postEcCourseCalendarPlan` |
| `GET` | `/ec_course_calendar_plan/{p1}` | `getEcCourseCalendarPlanById` |
| `DELETE` | `/ec_course_calendar_plan/{p1}` | `deleteEcCourseCalendarPlanById` |
| `POST` | `/ec_course_calendar_plan/{p1}/finish` | `postEcCourseCalendarPlanByIdFinish` |
| `POST` | `/ec_course_calendar_plan/{p1}/recalc` | `postEcCourseCalendarPlanByIdRecalc` |
| `GET` | `/ec_course_lesson_plan` | `getEcCourseLessonPlan` |
| `POST` | `/ec_course_lesson_plan` | `postEcCourseLessonPlan` |
| `GET` | `/ec_course_lesson_plan/{p1}` | `getEcCourseLessonPlanById` |
| `PUT` | `/ec_course_lesson_plan/{p1}` | `putEcCourseLessonPlanById` |
| `DELETE` | `/ec_course_lesson_plan/{p1}` | `deleteEcCourseLessonPlanById` |
| `POST` | `/ec_course_lesson_plan/{p1}/parse` | `postEcCourseLessonPlanByIdParse` |
| `GET` | `/ec_fields` | `getEcFields` |
| `GET` | `/ec_forms` | `getEcForms` |
| `POST` | `/ec_forms` | `postEcForms` |
| `POST` | `/ec_forms/list` | `postEcFormsList` |
| `PUT` | `/ec_forms/list` | `putEcFormsList` |
| `GET` | `/ec_forms/{p1}` | `getEcFormsById` |
| `PUT` | `/ec_forms/{p1}` | `putEcFormsById` |
| `DELETE` | `/ec_forms/{p1}` | `deleteEcFormsById` |
| `GET` | `/ec_group_student` | `getEcGroupStudent` |
| `POST` | `/ec_group_student` | `postEcGroupStudent` |
| `PUT` | `/ec_group_student/{p1}` | `putEcGroupStudentById` |
| `DELETE` | `/ec_group_student/{p1}` | `deleteEcGroupStudentById` |
| `GET` | `/ec_groups` | `getEcGroups` |
| `POST` | `/ec_groups` | `postEcGroups` |
| `GET` | `/ec_groups/list` | `getEcGroupsList` |
| `POST` | `/ec_groups/list` | `postEcGroupsList` |
| `GET` | `/ec_groups/{p1}` | `getEcGroupsById` |
| `PUT` | `/ec_groups/{p1}` | `putEcGroupsById` |
| `DELETE` | `/ec_groups/{p1}` | `deleteEcGroupsById` |
| `GET` | `/ec_homework_changelogs` | `getEcHomeworkChangelogs` |
| `GET` | `/ec_homework_entries` | `getEcHomeworkEntries` |
| `POST` | `/ec_homework_entries` | `postEcHomeworkEntries` |
| `GET` | `/ec_homework_entries/{p1}` | `getEcHomeworkEntriesById` |
| `PUT` | `/ec_homework_entries/{p1}` | `putEcHomeworkEntriesById` |
| `DELETE` | `/ec_homework_entries/{p1}` | `deleteEcHomeworkEntriesById` |
| `GET` | `/ec_homework_presence` | `getEcHomeworkPresence` |
| `GET` | `/ec_homeworks` | `getEcHomeworks` |
| `POST` | `/ec_homeworks` | `postEcHomeworks` |
| `GET` | `/ec_homeworks/{p1}` | `getEcHomeworksById` |
| `PUT` | `/ec_homeworks/{p1}` | `putEcHomeworksById` |
| `DELETE` | `/ec_homeworks/{p1}` | `deleteEcHomeworksById` |
| `DELETE` | `/ec_homeworks/{p1}/forever` | `deleteEcHomeworksByIdForever` |
| `GET` | `/ec_homeworks/{p1}/restore` | `getEcHomeworksByIdRestore` |
| `GET` | `/ec_lesson_comments` | `getEcLessonComments` |
| `POST` | `/ec_lesson_comments` | `postEcLessonComments` |
| `GET` | `/ec_lesson_comments/{p1}` | `getEcLessonCommentsById` |
| `PUT` | `/ec_lesson_comments/{p1}` | `putEcLessonCommentsById` |
| `DELETE` | `/ec_lesson_comments/{p1}` | `deleteEcLessonCommentsById` |
| `GET` | `/ec_lesson_replacements` | `getEcLessonReplacements` |
| `POST` | `/ec_lesson_replacements` | `postEcLessonReplacements` |
| `PUT` | `/ec_lesson_replacements/{p1}` | `putEcLessonReplacementsByReplacementId` |
| `DELETE` | `/ec_lesson_replacements/{p1}` | `deleteEcLessonReplacementsByReplacementId` |
| `GET` | `/ec_marks` | `getEcMarks` |
| `POST` | `/ec_marks` | `postEcMarks` |
| `GET` | `/ec_marks/ec_marks_presence` | `getEcMarksEcMarksPresence` |
| `GET` | `/ec_marks/{p1}` | `getEcMarksById` |
| `PUT` | `/ec_marks/{p1}` | `putEcMarksById` |
| `DELETE` | `/ec_marks/{p1}` | `deleteEcMarksById` |
| `GET` | `/ec_marks/{p1}/restore` | `getEcMarksByIdRestore` |
| `GET` | `/ec_parallel_curricula` | `getEcParallelCurricula` |
| `POST` | `/ec_parallel_curricula` | `postEcParallelCurricula` |
| `GET` | `/ec_parallel_curricula/{p1}` | `getEcParallelCurriculaById` |
| `PUT` | `/ec_parallel_curricula/{p1}` | `putEcParallelCurriculaById` |
| `DELETE` | `/ec_parallel_curricula/{p1}` | `deleteEcParallelCurriculaById` |
| `GET` | `/ec_schedule_items` | `getEcScheduleItems` |
| `POST` | `/ec_schedule_items` | `postEcScheduleItems` |
| `GET` | `/ec_schedule_items/nearby` | `getEcScheduleItemsNearby` |
| `GET` | `/ec_schedule_items/{p1}` | `getEcScheduleItemsById` |
| `PUT` | `/ec_schedule_items/{p1}` | `putEcScheduleItemsById` |
| `DELETE` | `/ec_schedule_items/{p1}` | `deleteEcScheduleItemsById` |
| `GET` | `/ec_schedule_items/{p1}/accessible_teachers` | `getEcScheduleItemsByEcScheduleItemIdAccessibleTeachers` |
| `GET` | `/ec_schedules` | `getEcSchedules` |
| `POST` | `/ec_schedules` | `postEcSchedules` |
| `GET` | `/ec_schedules/get_planned_weekly_load` | `getEcSchedulesGetPlannedWeeklyLoad` |
| `GET` | `/ec_schedules/{p1}` | `getEcSchedulesById` |
| `PUT` | `/ec_schedules/{p1}` | `putEcSchedulesById` |
| `DELETE` | `/ec_schedules/{p1}` | `deleteEcSchedulesById` |
| `PUT` | `/ec_schedules/{p1}/copy` | `putEcSchedulesByIdCopy` |
| `GET` | `/ec_student_homeworks` | `getEcStudentHomeworks` |
| `GET` | `/ec_student_homeworks/{p1}` | `getEcStudentHomeworksById` |
| `PUT` | `/ec_student_homeworks/{p1}` | `putEcStudentHomeworksById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |

## EcReportApi

База `ecReportPath`: школа: `/api/ej/ec/report_api/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/report/cleanup` | `getReportCleanup` |
| `GET` | `/report/download/{p1}` | `getReportDownloadByFileId` |
| `POST` | `/report/ecJournals/forGroups/xlsx` | `postReportEcJournalsForGroupsXlsx` |
| `POST` | `/report/ecJournals/forSchool/xlsx` | `postReportEcJournalsForSchoolXlsx` |
| `GET` | `/report/status/{p1}` | `getReportStatusByFileId` |

## EventCalendarApi

База `eventCalendarPath`: школа: `/api/eventcalendar/v1`; СПО: `/api/eventcalendar/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/api/events` | `getApiEvents` |
| `POST` | `/api/events` | `postApiEvents` |
| `GET` | `/api/events/schedule/pdf` | `getApiEventsSchedulePdf` |
| `GET` | `/api/events/v2` | `getApiEventsV2` |
| `GET` | `/api/events/{p1}` | `getApiEventsById` |
| `PUT` | `/api/events/{p1}` | `putApiEventsById` |
| `DELETE` | `/api/events/{p1}` | `deleteApiEventsById` |
| `POST` | `/api/s3/signer` | `postApiS3Signer` |
| `POST` | `/private/cache/clear` | `postPrivateCacheClear` |

## ExamApi

База `examPath`: школа: `/api/exam/v1`; СПО: `/api/exam/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/rest/secure/api/binding/{p1}/spec` | `getRestSecureApiBindingByBindingIdSpec` |
| `GET` | `/rest/secure/api/binding/{p1}/task` | `getRestSecureApiBindingByBindingIdTask` |
| `GET` | `/rest/secure/api/spec/bind/{p1}` | `getRestSecureApiSpecBindByBindingId` |
| `GET` | `/rest/secure/api/spec/{p1}` | `getRestSecureApiSpecBySpecId` |
| `POST` | `/rest/secure/assignment/review/attempt` | `postRestSecureAssignmentReviewAttempt` |
| `DELETE` | `/rest/secure/assignment/review/attempt` | `deleteRestSecureAssignmentReviewAttempt` |
| `POST` | `/rest/secure/assignment/review/attempt/answers` | `postRestSecureAssignmentReviewAttemptAnswers` |
| `DELETE` | `/rest/secure/assignment/review/attempt/answers` | `deleteRestSecureAssignmentReviewAttemptAnswers` |
| `POST` | `/rest/secure/assignment/{p1}_to_{p2}` | `postRestSecureAssignmentByTargetTypeToContextType` |
| `DELETE` | `/rest/secure/assignment/{p1}_to_{p2}` | `deleteRestSecureAssignmentByTargetTypeToContextType` |
| `GET` | `/rest/secure/auth/aclx/user_info` | `getRestSecureAuthAclxUserInfo` |
| `POST` | `/rest/secure/auth/aclx/user_info` | `postRestSecureAuthAclxUserInfo` |
| `PUT` | `/rest/secure/auth/aclx/user_info` | `putRestSecureAuthAclxUserInfo` |
| `PATCH` | `/rest/secure/auth/aclx/user_info` | `patchRestSecureAuthAclxUserInfo` |
| `DELETE` | `/rest/secure/auth/aclx/user_info` | `deleteRestSecureAuthAclxUserInfo` |
| `HEAD` | `/rest/secure/auth/aclx/user_info` | `headRestSecureAuthAclxUserInfo` |
| `OPTIONS` | `/rest/secure/auth/aclx/user_info` | `optionsRestSecureAuthAclxUserInfo` |
| `GET` | `/rest/secure/auth/permissions` | `getRestSecureAuthPermissions` |
| `POST` | `/rest/secure/auth/permissions` | `postRestSecureAuthPermissions` |
| `PUT` | `/rest/secure/auth/permissions` | `putRestSecureAuthPermissions` |
| `PATCH` | `/rest/secure/auth/permissions` | `patchRestSecureAuthPermissions` |
| `DELETE` | `/rest/secure/auth/permissions` | `deleteRestSecureAuthPermissions` |
| `HEAD` | `/rest/secure/auth/permissions` | `headRestSecureAuthPermissions` |
| `OPTIONS` | `/rest/secure/auth/permissions` | `optionsRestSecureAuthPermissions` |
| `POST` | `/rest/secure/autogenerator/tasks/count` | `postRestSecureAutogeneratorTasksCount` |
| `POST` | `/rest/secure/autogenerator/tasks/generate` | `postRestSecureAutogeneratorTasksGenerate` |
| `POST` | `/rest/secure/challenge/answers_fan/users` | `postRestSecureChallengeAnswersFanUsers` |
| `GET` | `/rest/secure/challenge/assignment/context/{p1}/result` | `getRestSecureChallengeAssignmentContextByAssignmentContextIdResult` |
| `POST` | `/rest/secure/challenge/calc/max_score` | `postRestSecureChallengeCalcMaxScore` |
| `POST` | `/rest/secure/challenge/generate_by/binding` | `postRestSecureChallengeGenerateByBinding` |
| `POST` | `/rest/secure/challenge/generate_by/binding-library` | `postRestSecureChallengeGenerateByBindingLibrary` |
| `POST` | `/rest/secure/challenge/generate_by/spec` | `postRestSecureChallengeGenerateBySpec` |
| `POST` | `/rest/secure/challenge/generate_by/task` | `postRestSecureChallengeGenerateByTask` |
| `POST` | `/rest/secure/challenge/generate_by/tasks_kit` | `postRestSecureChallengeGenerateByTasksKit` |
| `GET` | `/rest/secure/challenge/specification/{p1}/preview` | `getRestSecureChallengeSpecificationByIdPreview` |
| `GET` | `/rest/secure/challenge/stateexam/spec/{p1}/preview` | `getRestSecureChallengeStateexamSpecByIdPreview` |
| `GET` | `/rest/secure/challenge/stateexam/task/{p1}/preview` | `getRestSecureChallengeStateexamTaskByIdPreview` |
| `POST` | `/rest/secure/challenge/task/answer` | `postRestSecureChallengeTaskAnswer` |
| `POST` | `/rest/secure/challenge/task/answer/estimation` | `postRestSecureChallengeTaskAnswerEstimation` |
| `GET` | `/rest/secure/challenge/task/answers` | `getRestSecureChallengeTaskAnswers` |
| `GET` | `/rest/secure/challenge/task/{p1}/answers_fan` | `getRestSecureChallengeTaskByChallengeTaskIdAnswersFan` |
| `GET` | `/rest/secure/challenge/task/{p1}/preview` | `getRestSecureChallengeTaskByIdPreview` |
| `GET` | `/rest/secure/challenge/{p1}/answers_fan/meta` | `getRestSecureChallengeByChallengeIdAnswersFanMeta` |
| `GET` | `/rest/secure/challenge/{p1}/assignments` | `getRestSecureChallengeByChallengeIdAssignments` |
| `GET` | `/rest/secure/challenge/{p1}/assignments/my` | `getRestSecureChallengeByChallengeIdAssignmentsMy` |
| `GET` | `/rest/secure/challenge/{p1}/attempt/{p2}/result` | `getRestSecureChallengeByChallengeIdAttemptByAttemptIdResult` |
| `POST` | `/rest/secure/challenge/{p1}/complete` | `postRestSecureChallengeByChallengeIdComplete` |
| `POST` | `/rest/secure/challenge/{p1}/complete_attempt` | `postRestSecureChallengeByChallengeIdCompleteAttempt` |
| `GET` | `/rest/secure/challenge/{p1}/info` | `getRestSecureChallengeByChallengeIdInfo` |
| `GET` | `/rest/secure/challenge/{p1}/results` | `getRestSecureChallengeByChallengeIdResults` |
| `POST` | `/rest/secure/challenge/{p1}/start-attempt` | `postRestSecureChallengeByChallengeIdStartAttempt` |
| `PATCH` | `/rest/secure/challenge/{p1}/task/{p2}/action` | `patchRestSecureChallengeByChallengeIdTaskByChallengeTaskIdAction` |
| `GET` | `/rest/secure/challenge_settings` | `getRestSecureChallengeSettings` |
| `POST` | `/rest/secure/challenge_settings/` | `postRestSecureChallengeSettings` |
| `POST` | `/rest/secure/challenge_settings/preset` | `postRestSecureChallengeSettingsPreset` |
| `GET` | `/rest/secure/challenge_settings/preset/{p1}` | `getRestSecureChallengeSettingsPresetById` |
| `PUT` | `/rest/secure/challenge_settings/preset/{p1}` | `putRestSecureChallengeSettingsPresetById` |
| `DELETE` | `/rest/secure/challenge_settings/preset/{p1}` | `deleteRestSecureChallengeSettingsPresetByPresetId` |
| `GET` | `/rest/secure/challenge_settings/presets` | `getRestSecureChallengeSettingsPresets` |
| `GET` | `/rest/secure/challenge_settings/{p1}` | `getRestSecureChallengeSettingsById` |
| `POST` | `/rest/secure/challenge_settings/{p1}/relate_to` | `postRestSecureChallengeSettingsByChallengeSettingsIdRelateTo` |
| `GET` | `/rest/secure/challenge_settings/{p1}/related_materials` | `getRestSecureChallengeSettingsBySettingsIdRelatedMaterials` |
| `GET` | `/rest/secure/draft/spec` | `getRestSecureDraftSpec` |
| `POST` | `/rest/secure/draft/spec` | `postRestSecureDraftSpec` |
| `GET` | `/rest/secure/draft/task` | `getRestSecureDraftTask` |
| `POST` | `/rest/secure/draft/task` | `postRestSecureDraftTask` |
| `GET` | `/rest/secure/folder/root` | `getRestSecureFolderRoot` |
| `GET` | `/rest/secure/folder/{p1}` | `getRestSecureFolderByFolderId` |
| `GET` | `/rest/secure/meta/answer_type` | `getRestSecureMetaAnswerType` |
| `GET` | `/rest/secure/meta/education_level` | `getRestSecureMetaEducationLevel` |
| `GET` | `/rest/secure/meta/folder` | `getRestSecureMetaFolder` |
| `GET` | `/rest/secure/meta/folder/material/spec/{p1}` | `getRestSecureMetaFolderMaterialSpecByMaterialId` |
| `GET` | `/rest/secure/meta/folder/material/task/{p1}` | `getRestSecureMetaFolderMaterialTaskByMaterialId` |
| `GET` | `/rest/secure/meta/moderation_statuses/materials` | `getRestSecureMetaModerationStatusesMaterials` |
| `GET` | `/rest/secure/meta/studying_level` | `getRestSecureMetaStudyingLevel` |
| `GET` | `/rest/secure/meta/subject` | `getRestSecureMetaSubject` |
| `GET` | `/rest/secure/meta/thematic_frames/{p1}` | `getRestSecureMetaThematicFramesBySubjectProgramId` |
| `GET` | `/rest/secure/meta/types/functional_literacy` | `getRestSecureMetaTypesFunctionalLiteracy` |
| `GET` | `/rest/secure/meta/types/materials` | `getRestSecureMetaTypesMaterials` |
| `GET` | `/rest/secure/score_settings_types/` | `getRestSecureScoreSettingsTypes` |
| `POST` | `/rest/secure/spec` | `postRestSecureSpec` |
| `POST` | `/rest/secure/spec/autogenerated` | `postRestSecureSpecAutogenerated` |
| `PUT` | `/rest/secure/spec/autogenerated/{p1}` | `putRestSecureSpecAutogeneratedById` |
| `POST` | `/rest/secure/spec/validate/basic_info` | `postRestSecureSpecValidateBasicInfo` |
| `GET` | `/rest/secure/spec/{p1}` | `getRestSecureSpecById` |
| `PUT` | `/rest/secure/spec/{p1}` | `putRestSecureSpecById` |
| `POST` | `/rest/secure/spec/{p1}/copy` | `postRestSecureSpecByIdCopy` |
| `GET` | `/rest/secure/spec/{p1}/import` | `getRestSecureSpecByIdImport` |
| `GET` | `/rest/secure/spec/{p1}/moderation/status` | `getRestSecureSpecByIdModerationStatus` |
| `GET` | `/rest/secure/spec/{p1}/tasks/moderation/status` | `getRestSecureSpecBySpecIdTasksModerationStatus` |
| `POST` | `/rest/secure/task` | `postRestSecureTask` |
| `GET` | `/rest/secure/task/testing_settings` | `getRestSecureTaskTestingSettings` |
| `POST` | `/rest/secure/task/testing_settings` | `postRestSecureTaskTestingSettings` |
| `PUT` | `/rest/secure/task/testing_settings` | `putRestSecureTaskTestingSettings` |
| `DELETE` | `/rest/secure/task/testing_settings` | `deleteRestSecureTaskTestingSettings` |
| `GET` | `/rest/secure/task/{p1}` | `getRestSecureTaskById` |
| `PUT` | `/rest/secure/task/{p1}` | `putRestSecureTaskById` |
| `POST` | `/rest/secure/task/{p1}/copy` | `postRestSecureTaskByIdCopy` |
| `GET` | `/rest/secure/task/{p1}/import` | `getRestSecureTaskByIdImport` |
| `GET` | `/rest/secure/task/{p1}/moderation/status` | `getRestSecureTaskByIdModerationStatus` |

## LibCmsApi

База `libCmsPath`: СПО: `/api/lib/cms/v5`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/abuses_queue` | `getAbusesQueue` |
| `GET` | `/abuses_queue/csv` | `getAbusesQueueCsv` |
| `PATCH` | `/admin/profiles/{p1}` | `patchAdminProfilesById` |
| `GET` | `/admin/publishing_houses` | `getAdminPublishingHouses` |
| `POST` | `/admin/publishing_houses` | `postAdminPublishingHouses` |
| `PUT` | `/admin/publishing_houses/reorder` | `putAdminPublishingHousesReorder` |
| `GET` | `/admin/publishing_houses/{p1}` | `getAdminPublishingHousesById` |
| `PATCH` | `/admin/publishing_houses/{p1}` | `patchAdminPublishingHousesById` |
| `DELETE` | `/admin/publishing_houses/{p1}` | `deleteAdminPublishingHousesById` |
| `GET` | `/admin/publishing_houses/{p1}/gallery` | `getAdminPublishingHousesByIdGallery` |
| `POST` | `/admin/publishing_houses/{p1}/gallery/create_multiple` | `postAdminPublishingHousesByIdGalleryCreateMultiple` |
| `DELETE` | `/admin/publishing_houses/{p1}/gallery/delete_multiple` | `deleteAdminPublishingHousesByIdGalleryDeleteMultiple` |
| `PUT` | `/admin/publishing_houses/{p1}/gallery/reorder` | `putAdminPublishingHousesByIdGalleryReorder` |
| `GET` | `/admin/reports/abuses_history` | `getAdminReportsAbusesHistory` |
| `GET` | `/admin/reports/abuses_queue` | `getAdminReportsAbusesQueue` |
| `GET` | `/admin/reports/correctors_queue` | `getAdminReportsCorrectorsQueue` |
| `GET` | `/admin/reports/moderation_status_history` | `getAdminReportsModerationStatusHistory` |
| `GET` | `/admin/reports/moderators_by_name_queue` | `getAdminReportsModeratorsByNameQueue` |
| `GET` | `/admin/reports/moderators_by_subject_program_queue` | `getAdminReportsModeratorsBySubjectProgramQueue` |
| `GET` | `/admin/reports/published_material_history` | `getAdminReportsPublishedMaterialHistory` |
| `GET` | `/admin/reports/tags_history` | `getAdminReportsTagsHistory` |
| `GET` | `/admin/reports/user_registry` | `getAdminReportsUserRegistry` |
| `GET` | `/business_types` | `getBusinessTypes` |
| `POST` | `/business_types` | `postBusinessTypes` |
| `GET` | `/business_types/{p1}` | `getBusinessTypesById` |
| `PATCH` | `/business_types/{p1}` | `patchBusinessTypesById` |
| `DELETE` | `/business_types/{p1}` | `deleteBusinessTypesById` |
| `GET` | `/compilations` | `getCompilations` |
| `POST` | `/compilations` | `postCompilations` |
| `GET` | `/compilations/{p1}` | `getCompilationsById` |
| `PATCH` | `/compilations/{p1}` | `patchCompilationsById` |
| `DELETE` | `/compilations/{p1}` | `deleteCompilationsById` |
| `PATCH` | `/compilations/{p1}/mark_as_view` | `patchCompilationsByIdMarkAsView` |
| `GET` | `/compilations/{p1}/materials` | `getCompilationsByIdMaterials` |
| `POST` | `/compilations/{p1}/materials` | `postCompilationsByIdMaterials` |
| `GET` | `/current_profile` | `getCurrentProfile` |
| `GET` | `/internal/grants` | `getInternalGrants` |
| `GET` | `/internal/materials` | `getInternalMaterials` |
| `POST` | `/internal/materials` | `postInternalMaterials` |
| `GET` | `/internal/materials/csv` | `getInternalMaterialsCsv` |
| `GET` | `/internal/materials/{p1}` | `getInternalMaterialsById` |
| `PATCH` | `/internal/materials/{p1}` | `patchInternalMaterialsById` |
| `DELETE` | `/internal/materials/{p1}` | `deleteInternalMaterialsById` |
| `POST` | `/internal/move_entities` | `postInternalMoveEntities` |
| `GET` | `/internal/policies` | `getInternalPolicies` |
| `POST` | `/internal/policies` | `postInternalPolicies` |
| `GET` | `/internal/policies/{p1}` | `getInternalPoliciesById` |
| `PATCH` | `/internal/policies/{p1}` | `patchInternalPoliciesById` |
| `DELETE` | `/internal/policies/{p1}` | `deleteInternalPoliciesById` |
| `POST` | `/internal/policy_grants` | `postInternalPolicyGrants` |
| `PATCH` | `/internal/policy_grants/{p1}` | `patchInternalPolicyGrantsById` |
| `DELETE` | `/internal/policy_grants/{p1}` | `deleteInternalPolicyGrantsById` |
| `GET` | `/internal/user_policies` | `getInternalUserPolicies` |
| `GET` | `/internal/users/search` | `getInternalUsersSearch` |
| `GET` | `/licenses/materials` | `getLicensesMaterials` |
| `POST` | `/licenses/materials_policies` | `postLicensesMaterialsPolicies` |
| `DELETE` | `/licenses/materials_policies` | `deleteLicensesMaterialsPolicies` |
| `GET` | `/licenses/policies` | `getLicensesPolicies` |
| `POST` | `/licenses/policies` | `postLicensesPolicies` |
| `GET` | `/licenses/policies/{p1}` | `getLicensesPoliciesById` |
| `PATCH` | `/licenses/policies/{p1}` | `patchLicensesPoliciesById` |
| `DELETE` | `/licenses/policies/{p1}` | `deleteLicensesPoliciesById` |
| `GET` | `/licenses/policies_history` | `getLicensesPoliciesHistory` |
| `GET` | `/licenses/publishing_houses` | `getLicensesPublishingHouses` |
| `GET` | `/main_page` | `getMainPage` |
| `GET` | `/material_tags` | `getMaterialTags` |
| `POST` | `/material_tags` | `postMaterialTags` |
| `DELETE` | `/material_tags` | `deleteMaterialTags` |
| `GET` | `/material_types` | `getMaterialTypes` |
| `GET` | `/materials` | `getMaterials` |
| `POST` | `/materials` | `postMaterials` |
| `GET` | `/materials/{p1}` | `getMaterialsById` |
| `PATCH` | `/materials/{p1}` | `patchMaterialsById` |
| `DELETE` | `/materials/{p1}` | `deleteMaterialsById` |
| `GET` | `/materials/{p1}/permissions` | `getMaterialsByIdPermissions` |
| `PATCH` | `/materials/{p1}/publish` | `patchMaterialsByIdPublish` |
| `PATCH` | `/materials/{p1}/unpublish` | `patchMaterialsByIdUnpublish` |
| `GET` | `/moderation_comments` | `getModerationComments` |
| `POST` | `/moderation_comments` | `postModerationComments` |
| `GET` | `/moderation_comments/{p1}` | `getModerationCommentsById` |
| `PATCH` | `/moderation_comments/{p1}` | `patchModerationCommentsById` |
| `DELETE` | `/moderation_comments/{p1}` | `deleteModerationCommentsById` |
| `PATCH` | `/moderation_comments/{p1}/resolve` | `patchModerationCommentsByIdResolve` |
| `GET` | `/moderation_queue` | `getModerationQueue` |
| `GET` | `/moderation_queue/available_correctors` | `getModerationQueueAvailableCorrectors` |
| `GET` | `/moderation_queue/available_moderators` | `getModerationQueueAvailableModerators` |
| `GET` | `/moderation_queue/correctors` | `getModerationQueueCorrectors` |
| `GET` | `/moderation_queue/csv` | `getModerationQueueCsv` |
| `PATCH` | `/moderation_queue/distribute` | `patchModerationQueueDistribute` |
| `GET` | `/moderation_queue/moderators` | `getModerationQueueModerators` |
| `PATCH` | `/moderation_queue/pause` | `patchModerationQueuePause` |
| `PATCH` | `/moderation_queue/resume` | `patchModerationQueueResume` |
| `GET` | `/moderation_queue/{p1}/similar_queues` | `getModerationQueueByIdSimilarQueues` |
| `GET` | `/plagiarism_check_requests` | `getPlagiarismCheckRequests` |
| `POST` | `/plagiarism_check_requests` | `postPlagiarismCheckRequests` |
| `GET` | `/profile_properties` | `getProfileProperties` |
| `POST` | `/profile_properties` | `postProfileProperties` |
| `GET` | `/profile_properties/current_profile` | `getProfilePropertiesCurrentProfile` |
| `GET` | `/profile_properties/profiles/{p1}` | `getProfilePropertiesProfilesByProfileId` |
| `PUT` | `/profile_properties/profiles/{p1}` | `putProfilePropertiesProfilesByProfileId` |
| `PATCH` | `/profile_properties/{p1}` | `patchProfilePropertiesById` |
| `DELETE` | `/profile_properties/{p1}` | `deleteProfilePropertiesById` |
| `GET` | `/sections` | `getSections` |
| `POST` | `/sections` | `postSections` |
| `GET` | `/sections/all` | `getSectionsAll` |
| `GET` | `/sections/{p1}` | `getSectionsById` |
| `PATCH` | `/sections/{p1}` | `patchSectionsById` |
| `DELETE` | `/sections/{p1}` | `deleteSectionsById` |
| `PATCH` | `/sections/{p1}/sort` | `patchSectionsByIdSort` |
| `GET` | `/share` | `getShare` |
| `POST` | `/share` | `postShare` |
| `GET` | `/share/{p1}` | `getShareById` |
| `PATCH` | `/share/{p1}` | `patchShareById` |
| `DELETE` | `/share/{p1}` | `deleteShareById` |
| `GET` | `/shared_material_users` | `getSharedMaterialUsers` |
| `PATCH` | `/shared_material_users/approve` | `patchSharedMaterialUsersApprove` |
| `PATCH` | `/shared_material_users/reject` | `patchSharedMaterialUsersReject` |
| `GET` | `/subtitles` | `getSubtitles` |
| `POST` | `/subtitles` | `postSubtitles` |
| `PATCH` | `/subtitles` | `patchSubtitles` |
| `DELETE` | `/subtitles` | `deleteSubtitles` |
| `POST` | `/subtitles/generate` | `postSubtitlesGenerate` |
| `GET` | `/surveys/available` | `getSurveysAvailable` |
| `POST` | `/surveys/{p1}/user_answers` | `postSurveysByIdUserAnswers` |
| `GET` | `/system_covers` | `getSystemCovers` |
| `POST` | `/system_covers` | `postSystemCovers` |
| `GET` | `/system_covers/{p1}` | `getSystemCoversById` |
| `PATCH` | `/system_covers/{p1}` | `patchSystemCoversById` |
| `DELETE` | `/system_covers/{p1}` | `deleteSystemCoversById` |
| `GET` | `/user_subscribers/count` | `getUserSubscribersCount` |

## LogApi

База `logPath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/logs` | `getLogs` |
| `POST` | `/logs` | `postLogs` |
| `PUT` | `/logs` | `putLogs` |
| `GET` | `/logs/count` | `getLogsCount` |

## LRSApi

База `lrsPath`: школа: `/api/lrs/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/auth` | `postAuth` |
| `GET` | `/results/` | `getResults` |
| `GET` | `/results/{p1}` | `getResultsById` |

## LRSV2Api

База `lrsV2Path`: школа: `/api/lrs/v2`; СПО: `/api/lrs/v2`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/bulk/results` | `postBulkResults` |
| `GET` | `/results` | `getResults` |

## MaterialsV1Api

База `materialsv1Path`: школа: `/api/materials/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/bulk/registered_uuids` | `postBulkRegisteredUuids` |
| `GET` | `/partners` | `getPartners` |
| `POST` | `/register` | `postRegister` |

## MaterialsV2Api

База `materialsv2Path`: школа: `/api/materials/v2`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/bulk/uuids` | `postBulkUuids` |
| `POST` | `/register` | `postRegister` |

## MaterialsV3Api

База `materialsv3Path`: школа: `/api/materials/v3`; СПО: `/api/materials/v3`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/materials/bulk/uuids` | `postMaterialsBulkUuids` |
| `POST` | `/materials/register` | `postMaterialsRegister` |

## NsiDictionariesApi

База `nsiDictionariesPath`: школа: `/api/nsi/dictionaries/v1`; СПО: `/api/nsi/dictionaries/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/{p1}` | `getByCode` |

## NsiThemeFrameApi

База `nsiThemeFramePath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/catalogObjects` | `postCatalogObjects` |
| `GET` | `/catalogObjects/columns` | `getCatalogObjectsColumns` |
| `POST` | `/catalogObjects/search` | `postCatalogObjectsSearch` |
| `POST` | `/catalogObjects/search/child` | `postCatalogObjectsSearchChild` |
| `PUT` | `/catalogObjects/{p1}` | `putCatalogObjectsByObjectId` |
| `DELETE` | `/catalogObjects/{p1}` | `deleteCatalogObjectsByObjectId` |
| `POST` | `/exportFilters` | `postExportFilters` |
| `POST` | `/exportFilters/search` | `postExportFiltersSearch` |
| `GET` | `/exportFilters/{p1}` | `getExportFiltersByFilterId` |
| `PUT` | `/exportFilters/{p1}` | `putExportFiltersByFilterId` |
| `DELETE` | `/exportFilters/{p1}` | `deleteExportFiltersByFilterId` |
| `POST` | `/exports` | `postExports` |
| `POST` | `/exports/search` | `postExportsSearch` |
| `GET` | `/files/{p1}` | `getFilesByFileId` |
| `GET` | `/files/{p1}/metadata` | `getFilesByFileIdMetadata` |
| `POST` | `/fnsi/search` | `postFnsiSearch` |
| `POST` | `/fnsi/sync` | `postFnsiSync` |
| `POST` | `/import` | `postImport` |
| `DELETE` | `/import` | `deleteImport` |
| `POST` | `/import/file` | `postImportFile` |
| `POST` | `/import/search` | `postImportSearch` |
| `GET` | `/tree/de` | `getTreeDe` |
| `GET` | `/tree/subjects` | `getTreeSubjects` |
| `GET` | `/tree/themes` | `getTreeThemes` |
| `GET` | `/tree/{p1}/de` | `getTreeByDeIdDe` |
| `GET` | `/tree/{p1}/programs` | `getTreeBySubjectIdPrograms` |

## OrganizerApi

База `organizerPath` (школьная ветка): `/api/ej/organizer/teacher/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/documents/{p1}` | `getDocumentsById` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/event_types_per_date` | `getEventTypesPerDate` |
| `GET` | `/events` | `getEvents` |
| `POST` | `/events` | `postEvents` |
| `GET` | `/events/count` | `getEventsCount` |
| `GET` | `/events/creators` | `getEventsCreators` |
| `GET` | `/events/optimum` | `getEventsOptimum` |
| `GET` | `/events/{p1}` | `getEventsById` |
| `PUT` | `/events/{p1}` | `putEventsById` |
| `DELETE` | `/events/{p1}` | `deleteEventsById` |
| `POST` | `/events/{p1}/cancel` | `postEventsByIdCancel` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |

## PartnerApi

База `partnerPath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/classes` | `getClasses` |
| `POST` | `/classes/agreements` | `postClassesAgreements` |
| `GET` | `/classes/class_list` | `getClassesClassList` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/homework_entries` | `getHomeworkEntries` |
| `POST` | `/homework_entries` | `postHomeworkEntries` |
| `GET` | `/homework_entries/{p1}` | `getHomeworkEntriesByHomeworkEntryId` |
| `PUT` | `/homework_entries/{p1}` | `putHomeworkEntriesByHomeworkEntryId` |
| `GET` | `/homeworks/attachments` | `getHomeworksAttachments` |
| `GET` | `/homeworks/dates` | `getHomeworksDates` |
| `GET` | `/homeworks/launch` | `getHomeworksLaunch` |
| `POST` | `/homeworks/results` | `postHomeworksResults` |
| `GET` | `/homeworks/results/lrs` | `getHomeworksResultsLrs` |
| `POST` | `/homeworks/results/lrs` | `postHomeworksResultsLrs` |
| `POST` | `/homeworks/save` | `postHomeworksSave` |
| `DELETE` | `/homeworks/{p1}/material/{p2}` | `deleteHomeworksByHomeworkEntryIdMaterialByMaterialId` |
| `GET` | `/monitor` | `getMonitor` |
| `GET` | `/monitor/health` | `getMonitorHealth` |
| `GET` | `/monitor/health/**` | `getMonitorHealthStar` |
| `GET` | `/monitor/info` | `getMonitorInfo` |
| `GET` | `/monitor/prometheus` | `getMonitorPrometheus` |
| `GET` | `/ping` | `getPing` |
| `GET` | `/staff` | `getStaff` |
| `GET` | `/students/education` | `getStudentsEducation` |
| `GET` | `/tutor/homework_entries` | `getTutorHomeworkEntries` |
| `POST` | `/tutor/homework_entries` | `postTutorHomeworkEntries` |
| `GET` | `/tutor/homework_entries/{p1}` | `getTutorHomeworkEntriesByHomeworkEntryId` |
| `PUT` | `/tutor/homework_entries/{p1}` | `putTutorHomeworkEntriesByHomeworkEntryId` |
| `POST` | `/tutor/homeworks` | `postTutorHomeworks` |
| `POST` | `/tutor/homeworks/results` | `postTutorHomeworksResults` |
| `GET` | `/tutor/homeworks/results/lrs` | `getTutorHomeworksResultsLrs` |
| `GET` | `/tutor/homeworks/{p1}` | `getTutorHomeworksById` |
| `PUT` | `/tutor/homeworks/{p1}` | `putTutorHomeworksByHomeworkId` |
| `GET` | `/tutor/tokens/authorization_code` | `getTutorTokensAuthorizationCode` |
| `GET` | `/tutor/tokens/session_code` | `getTutorTokensSessionCode` |
| `GET` | `/users` | `getUsers` |
| `GET` | `/v2/schools` | `getV2Schools` |
| `GET` | `/v2/students/education` | `getV2StudentsEducation` |
| `GET` | `/v3/students` | `getV3Students` |

## ProjectsCoreApi

База `projectsPath`: школа: `/api/projects/core`; СПО: `/api/projects/core`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/classes` | `getClasses` |
| `GET` | `/project-tasks` | `getProjectTasks` |
| `POST` | `/project-tasks` | `postProjectTasks` |
| `GET` | `/project-tasks/counter` | `getProjectTasksCounter` |
| `GET` | `/project-tasks/{p1}` | `getProjectTasksById` |
| `POST` | `/project-tasks/{p1}` | `postProjectTasksById` |
| `DELETE` | `/project-tasks/{p1}` | `deleteProjectTasksById` |
| `GET` | `/project-tasks/{p1}/comments` | `getProjectTasksByTaskIdComments` |
| `POST` | `/project-tasks/{p1}/comments` | `postProjectTasksByTaskIdComments` |
| `GET` | `/project-tasks/{p1}/comments/{p2}` | `getProjectTasksByTaskIdCommentsById` |
| `POST` | `/project-tasks/{p1}/comments/{p2}` | `postProjectTasksByTaskIdCommentsById` |
| `DELETE` | `/project-tasks/{p1}/comments/{p2}` | `deleteProjectTasksByTaskIdCommentsById` |

## ProjectsNotificationApi

База `projectsNotificationPath`: школа: `/api/projects/notification`; СПО: `/api/projects/notification`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/notifications` | `postNotifications` |

## ProjectsReceiverApi

База `projectsReceiverPath`: школа: `/api/projects/notification`; СПО: `/api/projects/notification`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `POST` | `/project-works/{p1}` | `postProjectWorksById` |
| `POST` | `/project-works/{p1}/status` | `postProjectWorksByIdStatus` |

## PsychologyApi

База `psychologyPath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/classLevels` | `getClassLevels` |
| `GET` | `/classUnits` | `getClassUnits` |
| `POST` | `/consultation-file` | `postConsultationFile` |
| `GET` | `/consultation-file/{p1}` | `getConsultationFileByFileId` |
| `DELETE` | `/consultation-file/{p1}` | `deleteConsultationFileByFileId` |
| `POST` | `/consultation-file/{p1}/replace` | `postConsultationFileByFileIdReplace` |
| `GET` | `/consultationEvaluation/evaluations` | `getConsultationEvaluationEvaluations` |
| `GET` | `/consultationEvaluation/evaluations/{p1}` | `getConsultationEvaluationEvaluationsByConsultationId` |
| `PUT` | `/consultationEvaluation/evaluations/{p1}` | `putConsultationEvaluationEvaluationsByConsultationId` |
| `POST` | `/consultations` | `postConsultations` |
| `PUT` | `/consultations` | `putConsultations` |
| `GET` | `/consultations/consultationsCalendar` | `getConsultationsConsultationsCalendar` |
| `GET` | `/consultations/participants` | `getConsultationsParticipants` |
| `GET` | `/consultations/participantsRoles` | `getConsultationsParticipantsRoles` |
| `GET` | `/consultations/perDate` | `getConsultationsPerDate` |
| `GET` | `/consultations/{p1}` | `getConsultationsById` |
| `PATCH` | `/consultations/{p1}` | `patchConsultationsById` |
| `POST` | `/consultations/{p1}/cancel` | `postConsultationsByIdCancel` |
| `POST` | `/consultations/{p1}/complete` | `postConsultationsByIdComplete` |
| `GET` | `/criteria/dictionary` | `getCriteriaDictionary` |
| `GET` | `/incidents` | `getIncidents` |
| `POST` | `/incidents` | `postIncidents` |
| `PUT` | `/incidents` | `putIncidents` |
| `POST` | `/incidents/addCriterion/{p1}` | `postIncidentsAddCriterionByCriterionId` |
| `POST` | `/incidents/additionalInformation/{p1}` | `postIncidentsAdditionalInformationByIncidentId` |
| `GET` | `/incidents/incidentResults` | `getIncidentsIncidentResults` |
| `POST` | `/incidents/parentsContactsAgreement` | `postIncidentsParentsContactsAgreement` |
| `GET` | `/incidents/parentsContactsAgreement/{p1}` | `getIncidentsParentsContactsAgreementByFileId` |
| `DELETE` | `/incidents/parentsContactsAgreement/{p1}` | `deleteIncidentsParentsContactsAgreementByFileId` |
| `POST` | `/incidents/primaryConsultation` | `postIncidentsPrimaryConsultation` |
| `GET` | `/incidents/primaryConsultation/{p1}` | `getIncidentsPrimaryConsultationByFileId` |
| `DELETE` | `/incidents/primaryConsultation/{p1}` | `deleteIncidentsPrimaryConsultationByFileId` |
| `PATCH` | `/incidents/revokeCriterion/{p1}` | `patchIncidentsRevokeCriterionByCriterionId` |
| `GET` | `/incidents/stateAttribute/dictionary` | `getIncidentsStateAttributeDictionary` |
| `GET` | `/incidents/status/dictionary` | `getIncidentsStatusDictionary` |
| `GET` | `/incidents/{p1}` | `getIncidentsById` |
| `PATCH` | `/incidents/{p1}` | `patchIncidentsById` |
| `POST` | `/incidents/{p1}/close` | `postIncidentsByIdClose` |
| `POST` | `/incidents/{p1}/criterionConfirmation` | `postIncidentsByIdCriterionConfirmation` |
| `POST` | `/incidents/{p1}/reopen` | `postIncidentsByIdReopen` |
| `POST` | `/incidents/{p1}/sendZVR` | `postIncidentsByIdSendZVR` |
| `GET` | `/psychologistClassAssignments` | `getPsychologistClassAssignments` |
| `PUT` | `/psychologistClassAssignments` | `putPsychologistClassAssignments` |
| `GET` | `/psychologistClassLevels` | `getPsychologistClassLevels` |
| `GET` | `/psychologistClassUnits` | `getPsychologistClassUnits` |
| `GET` | `/psychologistPersonAssignment` | `getPsychologistPersonAssignment` |
| `PUT` | `/psychologistPersonAssignment/byClass` | `putPsychologistPersonAssignmentByClass` |
| `GET` | `/psychologistPersonAssignment/{p1}` | `getPsychologistPersonAssignmentByClassUid` |
| `PUT` | `/psychologistPersonAssignment/{p1}` | `putPsychologistPersonAssignmentByClassUid` |
| `POST` | `/psychologistRequests` | `postPsychologistRequests` |
| `GET` | `/readOnly/classLevels` | `getReadOnlyClassLevels` |
| `GET` | `/readOnly/classUnits` | `getReadOnlyClassUnits` |
| `GET` | `/readOnly/counties` | `getReadOnlyCounties` |
| `GET` | `/readOnly/incidents` | `getReadOnlyIncidents` |
| `GET` | `/readOnly/schools` | `getReadOnlySchools` |
| `GET` | `/school/classes` | `getSchoolClasses` |
| `GET` | `/school/studentProfiles` | `getSchoolStudentProfiles` |
| `GET` | `/schools` | `getSchools` |
| `GET` | `/studentProfiles` | `getStudentProfiles` |
| `GET` | `/studentPsychologist` | `getStudentPsychologist` |

## S3proxyApi

База `s3proxyPath`: школа: `/storage`; СПО: `/storage`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/{p1}/{p2}` | `getByStorageByFileUri` |
| `POST` | `/{p1}/{p2}` | `postByStorageByFileUri` |
| `DELETE` | `/{p1}/{p2}` | `deleteByStorageByFileUri` |

## SocialApi

База `socialPath`: школа: `/api/social/v1`; СПО: `/api/profeducation/social/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/actuator` | `getActuator` |
| `GET` | `/actuator/env` | `getActuatorEnv` |
| `GET` | `/actuator/env/{p1}` | `getActuatorEnvByToMatch` |
| `GET` | `/actuator/health` | `getActuatorHealth` |
| `GET` | `/actuator/health/{p1}` | `getActuatorHealthByComponent` |
| `GET` | `/actuator/health/{p1}/{p2}` | `getActuatorHealthByComponentByInstance` |
| `GET` | `/actuator/heapdump` | `getActuatorHeapdump` |
| `GET` | `/actuator/info` | `getActuatorInfo` |
| `GET` | `/actuator/loggers` | `getActuatorLoggers` |
| `GET` | `/actuator/loggers/{p1}` | `getActuatorLoggersByName` |
| `POST` | `/actuator/loggers/{p1}` | `postActuatorLoggersByName` |
| `GET` | `/actuator/prometheus` | `getActuatorPrometheus` |
| `GET` | `/actuator/threaddump` | `getActuatorThreaddump` |
| `GET` | `/criteria` | `getCriteria` |
| `GET` | `/error` | `getError` |
| `POST` | `/error` | `postError` |
| `PUT` | `/error` | `putError` |
| `PATCH` | `/error` | `patchError` |
| `DELETE` | `/error` | `deleteError` |
| `HEAD` | `/error` | `headError` |
| `OPTIONS` | `/error` | `optionsError` |
| `GET` | `/monitoring_statuses` | `getMonitoringStatuses` |
| `GET` | `/reaction_levels` | `getReactionLevels` |
| `GET` | `/report/class_helper` | `getReportClassHelper` |
| `GET` | `/signal_states` | `getSignalStates` |
| `GET` | `/signals` | `getSignals` |
| `POST` | `/signals` | `postSignals` |
| `GET` | `/signals/{p1}` | `getSignalsById` |
| `PUT` | `/signals/{p1}` | `putSignalsById` |
| `DELETE` | `/signals/{p1}` | `deleteSignalsById` |
| `POST` | `/signals/{p1}/symptoms` | `postSignalsByIdSymptoms` |
| `GET` | `/symptoms` | `getSymptoms` |

## SocialClassmateApi

База `socialClassmatePath`: школа: `/api/social/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/criteria` | `getCriteria` |
| `GET` | `/criteria/dictionary` | `getCriteriaDictionary` |
| `GET` | `/monitoring_statuses` | `getMonitoringStatuses` |
| `GET` | `/reaction_levels` | `getReactionLevels` |
| `GET` | `/report/class_helper` | `getReportClassHelper` |
| `GET` | `/signal_states` | `getSignalStates` |
| `GET` | `/signals` | `getSignals` |
| `POST` | `/signals` | `postSignals` |
| `POST` | `/signals/search` | `postSignalsSearch` |
| `POST` | `/signals/send_to_dtszn/{p1}` | `postSignalsSendToDtsznById` |
| `GET` | `/signals/{p1}` | `getSignalsBySignalId` |
| `PUT` | `/signals/{p1}` | `putSignalsById` |
| `DELETE` | `/signals/{p1}` | `deleteSignalsById` |
| `POST` | `/signals/{p1}/symptoms` | `postSignalsBySignalIdSymptoms` |
| `GET` | `/signals/{p1}/weekly_monitoring` | `getSignalsBySignalIdWeeklyMonitoring` |
| `GET` | `/symptoms` | `getSymptoms` |

## SocialPsychologyApi

База `socialPsychologyPath`: **не установлена по конфигурации**.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/criteria` | `getCriteria` |
| `GET` | `/criteria/dictionary` | `getCriteriaDictionary` |
| `GET` | `/monitoring_statuses` | `getMonitoringStatuses` |
| `GET` | `/reaction_levels` | `getReactionLevels` |
| `GET` | `/report/class_helper` | `getReportClassHelper` |
| `GET` | `/signal_states` | `getSignalStates` |
| `GET` | `/signals` | `getSignals` |
| `POST` | `/signals` | `postSignals` |
| `GET` | `/signals/{p1}` | `getSignalsById` |
| `PUT` | `/signals/{p1}` | `putSignalsById` |
| `DELETE` | `/signals/{p1}` | `deleteSignalsById` |
| `POST` | `/signals/{p1}/symptoms` | `postSignalsByIdSymptoms` |
| `GET` | `/symptoms` | `getSymptoms` |

## SoftSkillsApi

База `softSkillsPath`: школа: `/api/soft_skills/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/periods` | `getPeriods` |
| `POST` | `/periods/answersTeacher` | `postPeriodsAnswersTeacher` |
| `GET` | `/periods/checkCurrentPeriodTeacher` | `getPeriodsCheckCurrentPeriodTeacher` |
| `POST` | `/survey` | `postSurvey` |
| `GET` | `/survey/questionsAnswers` | `getSurveyQuestionsAnswers` |
| `GET` | `/survey/studentSurvey` | `getSurveyStudentSurvey` |
| `GET` | `/survey/teacherSurvey` | `getSurveyTeacherSurvey` |
| `DELETE` | `/survey/{p1}` | `deleteSurveyById` |
| `GET` | `/teacherSubjects/forStudent` | `getTeacherSubjectsForStudent` |
| `GET` | `/teacherSubjects/forTeacher` | `getTeacherSubjectsForTeacher` |

## UserSettingsApi

База `usersettingsPath`: школа: `/api/usersettings/v1`; СПО: `/api/usersettings/v1`.

| HTTP | Путь относительно базы | Метод клиента |
|---|---|---|
| `GET` | `/` | `get` |
| `PUT` | `/` | `put` |
| `DELETE` | `/` | `delete` |

## Дополнительные методы дневника

Найдены ранее в открытом клиенте OctoDiary (`NetworkService.kt`); это другой источник, актуальность отдельно не проверялась.

| Хост | HTTP | Полный путь |
|---|---|---|
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/profile` |
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/marks` |
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/marks/{mark_id}` |
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/homeworks/short` |
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/visits` |
| `school.mos.ru` | `GET` | `/api/family/mobile/v1/school_info` |
| `school.mos.ru` | `GET` | `/api/ej/rating/v1/rank/class` |
| `school.mos.ru` | `POST` | `/lms/api/sessions` |
| `school.mos.ru` | `POST` | `/v3/auth/sudir/auth` |
| `dnevnik.mos.ru` | `GET` | `/acl/api/users/profile_info` |
| `dnevnik.mos.ru` | `GET` | `/core/api/profiles` |
| `dnevnik.mos.ru` | `GET` | `/api/meals/v1/clients` |

## Источники

- Сохранённая сборка `mes-ui-api.e6117ff9.js` учительского приложения.
- Сборка `https://school.mos.ru/teacher/static/js/mes-ui-api.b1807f1c.js`.
- Публичные конфигурации `/teacher/config/config.json` и `/spo/teacher/config/config.json`.
- Для дополнительного списка: `https://github.com/OctoDiary/OctoDiary-kt/blob/aed2fad2ca79b19b2e9699f3cc3885ab8c4490fc/app/src/main/java/org/bxkr/octodiary/network/NetworkService.kt`.
