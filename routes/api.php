<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// admin controller maping

use App\Http\Controllers\Admin\AdminLogin;
use App\Http\Controllers\Admin\OrgRegister;

// admin Controller end here

// user controller mapping
use App\Http\Controllers\Organisation\UserLogin;
use App\Http\Controllers\Organisation\ProcessMaster;
use App\Http\Controllers\Organisation\ProcessMembership;
use App\Http\Controllers\Organisation\ProcessDeposit;
use App\Http\Controllers\Organisation\ProcessBankAccount;
use App\Http\Controllers\Organisation\ProcessLoan;
use App\Http\Controllers\Organisation\ProcessInvestment;
use App\Http\Controllers\Organisation\ProcessBorrowings;
use App\Http\Controllers\Organisation\ProcessOpening;
use App\Http\Controllers\Organisation\ProcessFinancialReport;
use App\Http\Controllers\Organisation\ProcessModuleReport;
use App\Http\Controllers\Organisation\ProcessVoucherEntry;
use App\Http\Controllers\Organisation\ProcessRectify;
use App\Http\Controllers\Organisation\ProcessApprovel;
use App\Http\Controllers\Organisation\ProcessTrading;
// user Controller end here

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// admin login route

Route::post('/admin/login',[AdminLogin::class,'process_admin_login'])->middleware('api_access');

Route::group([
    'middleware' => ['auth:sanctum',]
],function(){
    Route::get('/admin/dashboard',[AdminLogin::class,'get_admin_dashboard']);
    Route::get('/admin/logout',[AdminLogin::class,'logout']);
    Route::get('/OrgSetup/GetType',[OrgRegister::class,'get_org_type']);
    Route::get('/OrgSetup/GetModule',[OrgRegister::class,'get_org_module']);
    Route::post('/OrgSetup/AddOrg',[OrgRegister::class,'process_org']);
    Route::get('/OrgSetup/OrgList',[OrgRegister::class,'get_org_list']);
    Route::post('/OrgSetup/UpdateOrg',[OrgRegister::class,'update_org']);
    Route::post('/OrgSetup/MapBranch',[OrgRegister::class,'process_org_branch']);
    Route::get('/OrgSetup/GetBranch/{org_id}',[OrgRegister::class,'get_orgwise_branch']);
    Route::post('/OrgSetup/AddModule',[OrgRegister::class,'process_org_module']);
    Route::post('/OrgSetup/AddFinancialYear',[OrgRegister::class,'process_org_fin_year']);
    Route::get('/OrgSetup/GetListOrgModule',[OrgRegister::class,'get_org_module_list']);
    Route::post('/OrgSetup/AddRentelData',[OrgRegister::class,'process_org_rental']);
    Route::post('/OrgSetup/AddSMSData',[OrgRegister::class,'process_sms_date']);
    Route::get('/OrgSetup/GetOrgUserRole',[OrgRegister::class,'get_org_user_role']);
    Route::post('/OrgSetup/AddOrgAdminUser',[OrgRegister::class,'process_org_admin_user']);
    Route::get('/OrgSetup/CheckFinYear/{org_id}',[OrgRegister::class,'check_fin_year']);
    Route::get('/OrgSetup/GetOrgAccountHead',[OrgRegister::class,'get_org_acct_headlist']);
    Route::post('/OrgSetup/AddOrgAcctSubHead',[OrgRegister::class,'process_org_acct_sub_head']);
    Route::post('/OrgSetup/AddOrgAcctLedger',[OrgRegister::class,'process_org_acct_ledger']);
    Route::get('/OrgSetup/GetOrgAcctSubHead',[OrgRegister::class,'get_org_acct_sub_head']);
    Route::get('/OrgSetup/GetorgAcctLedger',[OrgRegister::class,'get_org_acct_ledger']);
    Route::post('/admin/AddUser',[AdminLogin::class,'process_admin_user']);
    Route::post('/admin/ChangeUserPassword',[AdminLogin::class,'process_update_Password']);
    Route::get('/admin/GetRoleAsignUserList',[AdminLogin::class,'get_admin_user_list']);
    Route::get('/admin/AssignRoleList',[AdminLogin::class,'get_user_mappling_module']);
    Route::post('/admin/AssignAdminModule',[AdminLogin::class,'process_role_menue']);
    Route::get('/OrgSetup/GetDeposit/ProductType',[OrgRegister::class,'get_deposit_prod_type']);
    Route::get('/OrgSetup/GetDeposit/DepositType',[OrgRegister::class,'get_deposit_type']);
    Route::get('/OrgSetup/GetDeposit/AccountGl/{type_name}',[OrgRegister::class,'get_deposit_gl']);
    Route::post('/OrgSetup/DepositProduct/AddProduct',[OrgRegister::class,'process_deposit_product']);
    Route::get('/OrgSetup/DepositProduct/GetProdList',[OrgRegister::class,'get_product_list']);
    Route::get('/OrgSetup/DepositProduct/CheckModule/{org_id}',[OrgRegister::class,'check_org_deposit_module']);
    Route::get('/OrgSetup/DepositProduct/GetInttType',[OrgRegister::class,'get_deposit_intt_type']);
    Route::get('/OrgSetup/DepositProduct/GetDurUnit',[OrgRegister::class,'get_deposit_dur_unit']);
    Route::get('/OrgSetup/DepositProduct/GetFineOn',[OrgRegister::class,'get_deposit_fine_on']);
    Route::post('/OrgSetup/DepositProduct/MapOrgDepositProduct',[OrgRegister::class,'process_org_deposit_product']);
    Route::get('/OrgSetup/LoanProduct/GetProductType',[OrgRegister::class,'get_loan_prd_type']);
    Route::get('/OrgSetup/LoanProduct/AccountGl/{type_name}',[OrgRegister::class,'get_loan_gl']);
    Route::post('/OrgSetup/LoanProduct/AddProduct',[OrgRegister::class,'process_loan_product']);
    Route::get('/OrgSetup/LoanProduct/GetProdList',[OrgRegister::class,'get_losn_prod_list']);
    Route::get('/OrgSetup/LoanProduct/CheckModule/{org_id}',[OrgRegister::class,'check_org_loan_module']);
    Route::get('/OrgSetup/LoanProduct/GetRepayType',[OrgRegister::class,'get_loan_repay_type']);
    Route::get('/OrgSetup/LoanProduct/GetDurUnit',[OrgRegister::class,'get_loan_dur_unit']);
    Route::get('/OrgSetup/LoanProduct/GetOverdueOn',[OrgRegister::class,'get_loan_overdue_type']);
    Route::get('/OrgSetup/LoanProduct/GetGraceOn',[OrgRegister::class,'get_loan_greace_type']);
    Route::get('/OrgSetup/LoanProduct/GetDepositProd/{org_id}',[OrgRegister::class,'get_orgwise_deposit_prod']);
    Route::post('/OrgSetup/LoanProduct/MapProduct',[OrgRegister::class,'process_org_loan_product']);
    Route::get('/OrgSetup/GetMemberGL/{type_name}',[OrgRegister::class,'get_admission_gl']);
    Route::post('/OrgSetup/AddShareProduct',[OrgRegister::class,'process_share_product']);
});

// admin route end here

// user route here

Route::post('/user/login',[UserLogin::class,'process_user_login'])->middleware('api_access');
Route::get('/Org/GenereateOTP/{mailid}/{otpfor}',[UserLogin::class,'process_user_otp'])->middleware('api_access');
Route::get('/Org/VerifyOTP/{otp}/{mailid}',[UserLogin::class,'process_otp_verify'])->middleware('api_access');
Route::post('/Org/ForgotPassword',[UserLogin::class,'process_forgot_password'])->middleware('api_access');
Route::post('/Org/TerminateActiveSession',[UserLogin::class,'process_terminate_session'])->middleware('api_access');
Route::get('/Org/GetLoginFinYear',[UserLogin::class,'get_login_finyear'])->middleware('api_access');

Route::group([
    'middleware' => ['auth:sanctum',]
],function(){
    // login route
    Route::get('/Org/CheckDayBeginStatus',[UserLogin::class,'check_daybegin_sts']);
    Route::post('/Org/StartBusinessDays',[UserLogin::class,'process_daybegin']);
    Route::get('/Org/GetFinancialYear',[UserLogin::class,'get_current_financial_year']);
    Route::get('/Org/GetUserDashboard',[UserLogin::class,'get_dashboard']);
    Route::post('/Org/GetDashboardItem',[UserLogin::class,'get_dashboard_item']);
    Route::get('/Org/GetUserProfile',[UserLogin::class,'get_user_profile']);
    Route::put('/Org/UpdateUserProfile',[UserLogin::class,'process_update_user_prof']);
    Route::get('/Org/GetUserRole',[UserLogin::class,'get_user_role']);
    Route::post('/Org/AddUser',[UserLogin::class,'process_org_user']);
    Route::get('/Org/GetUserList',[UserLogin::class,'get_org_user_list']);
    Route::get('/Org/GetAllUserList',[UserLogin::class,'get_org_all_user_list']);
    Route::get('/Org/GetModuleList',[UserLogin::class,'get_module_menue_list']);
    Route::post('/Org/MapUserModule',[UserLogin::class,'process_map_user_module']);
    Route::put('/Org/CheckFinYear',[UserLogin::class,'process_check_year']);
    Route::post('/Org/User/ProcessLogOut',[UserLogin::class,'process_logout']);
    Route::put('/Org/UpdateDayBegin',[UserLogin::class,'process_update_daybegin']);
    Route::post('/Org/ProcessCheckPassword',[UserLogin::class,'process_check_password']);

    // login route end here

    // master route

    Route::post('/Org/MasterSetup/AddState',[ProcessMaster::class,'process_add_state']);
    Route::get('/Org/MasterSetup/GetStateList',[ProcessMaster::class,'get_sate_list']);
    Route::put('/Org/MasterSetup/UpdateState',[ProcessMaster::class,'process_update_state']);
    Route::post('/Org/MasterSetup/AddDistrict',[ProcessMaster::class,'process_add_district']);
    Route::get('/Org/MasterSetup/GetDistList',[ProcessMaster::class,'get_dist_list']);
    Route::put('/Org/MasterSetup/UpdateDist',[ProcessMaster::class,'process_update_dist']);
    Route::get('/Org/MasterSetup/GetStateWistDist',[ProcessMaster::class,'get_statewise_dist']);
    Route::post('/Org/MasterSetup/AddBlock',[ProcessMaster::class,'process_add_block']);
    Route::get('/Org/MasterSetup/GetBlockList',[ProcessMaster::class,'get_block_list']);
    Route::put('/Org/MasterSetup/UpdateBlock',[ProcessMaster::class,'process_update_block']);
    Route::post('/Org/MasterSetup/AddPoliceStation',[ProcessMaster::class,'process_add_police']);
    Route::get('/Org/MasterSetup/GetPoliceList',[ProcessMaster::class,'get_police_list']);
    Route::put('/Org/MasterSetup/UpdatePoliceStation',[ProcessMaster::class,'process_update_police']);
    Route::post('/Org/MasterSetup/AddPostOffice',[ProcessMaster::class,'process_add_postoffice']);
    Route::get('/Org/MasterSetup/GetPostOffice',[ProcessMaster::class,'get_post_office']);
    Route::put('/Org/MasterSetup/UpdatePostOffice',[ProcessMaster::class,'process_update_postoffice']);
    Route::get('/Org/MasterSetup/GetDistWiseBlock',[ProcessMaster::class,'get_distwise_block']);
    Route::post('/Org/MasterSetup/AddVillage',[ProcessMaster::class,'process_add_village']);
    Route::get('/Org/MasterSetup/GetVillageList',[ProcessMaster::class,'get_village_list']);
    Route::put('/Org/MasterSetup/UpdateVillage',[ProcessMaster::class,'process_update_village']);
    Route::post('/Org/MasterSetup/AddUnit',[ProcessMaster::class,'process_add_unit']);
    Route::get('/Org/MasterSetup/GetUnitList',[ProcessMaster::class,'get_unit_list']);
    Route::put('/Org/MasterSetup/UpdateUnit',[ProcessMaster::class,'process_update_unit']);
    Route::get('/Org/MasterSetup/GetCashDenom',[ProcessMaster::class,'get_cash_denom']);
    Route::get('/Org/MasterSetup/GetRelationType',[ProcessMaster::class,'get_relation_type']);
    Route::get('/Org/MasterSetup/GetGender',[ProcessMaster::class,'get_gender_list']);
    Route::get('/Org/MasterSetup/GetCaste',[ProcessMaster::class,'get_caste_list']);
    Route::get('/Org/MasterSetup/GetReligion',[ProcessMaster::class,'get_religion_list']);
    Route::get('/Org/MasterSetup/GetBlockWiseVilleage',[ProcessMaster::class,'get_blkwise_village']);
    Route::get('/Org/MasterSetup/GetDistWisePolice',[ProcessMaster::class,'get_distwise_police']);
    Route::get('/Org/MasterSetup/GetDistWisePost',[ProcessMaster::class,'get_distwise_post']);
    Route::post('/Org/MasterSetup/ProcessShareProduct',[ProcessMaster::class,'process_share_product']);
    Route::get('/Org/MasterSetup/ShareProductDetails',[ProcessMaster::class,'get_share_details']);
    Route::get('/Org/MasterSetup/GetAgentPayout',[ProcessMaster::class,'get_agent_paytype']);
    Route::post('/Org/MasterSetup/AddDepositAgent',[ProcessMaster::class,'process_deposit_agent']);
    Route::get('/Org/MasterSetup/GetDepositAgent',[ProcessMaster::class,'get_deposit_agent']);
    Route::post('/Org/MasterSetup/DepositIntSlab',[ProcessMaster::class,'deposit_Intt_Slab']);
    Route::get('/Org/MasterSetup/GetModuleActive',[ProcessMaster::class,'get_active_module']);
    Route::get('/Org/MasterSetup/GetPassbookConfig',[ProcessMaster::class,'get_passbook_config']);
    Route::post('/Org/MasterSetup/ConfigPassBook',[ProcessMaster::class,'process_config_passbook']);
    Route::get('/Org/MasterSetup/GetSubLedgHead',[ProcessMaster::class,'get_sub_ledg_head']);
    Route::post('/Org/MasterSetup/AddSubLedger',[ProcessMaster::class,'process_subledger']);
    Route::get('/Org/MasterSetup/GetSubledgerList',[ProcessMaster::class,'get_sub_ledger_list']);
    Route::put('/Org/MasterSetup/UpdateSubLedger',[ProcessMaster::class,'update_sub_ledger']);

    // end master route

    // membership route start here
    Route::get('/Org/Membership/GetMemberType',[ProcessMembership::class,'get_mem_type']);
    Route::post('/Org/MemberShip/AddProfile',[ProcessMembership::class,'process_member_profile_add']);
    Route::get('/Org/MemberShip/MemberUpdateData',[ProcessMembership::class,'get_member_update']);
    Route::put('/Org/MemberShip/UpdateMemberProfile',[ProcessMembership::class,'process_update_profile']);
    Route::get('/Org/MemberShip/GetGroupType',[ProcessMembership::class,'get_grp_type']);
    Route::post('/Org/MemberShip/AddGroupProfile',[ProcessMembership::class,'process_grp_prof_add']);
    Route::get('/Org/MemberShip/GroupUpdateData',[ProcessMembership::class,'get_grp_update']);
    Route::put('/Org/MemberShip/ProcessGrpUpdate',[ProcessMembership::class,'process_grp_update']);
    Route::post('/Org/MemberShip/AddInstProfile',[ProcessMembership::class,'process_inst_prof_add']);
    Route::get('/Org/MemberShip/InstUpdateData',[ProcessMembership::class,'get_inst_update']);
    Route::put('/Org/MemberShip/UpdateInstProfile',[ProcessMembership::class,'process_inst_prof_update']);
    Route::get('/Org/MemberShip/GetMemberData',[ProcessMembership::class,'get_member_data']);
    Route::get('/Org/MemberShip/GetMembershipData',[ProcessMembership::class,'get_membership_member_data']);
    Route::get('/Org/MemberShip/MemberSearch',[ProcessMembership::class,'process_member_search']);
    Route::get('/Org/MemberShip/GetProductData',[ProcessMembership::class,'get_shprod_details']);
    Route::post('/Org/MemberShip/AddMembership',[ProcessMembership::class,'process_membership']);
    Route::get('/Org/MemberShip/GetShereData',[ProcessMembership::class,'get_share_details']);
    Route::post('/Org/MemberShip/IssueShare',[ProcessMembership::class,'process_share_issue']);
    Route::post('/Org/MemberShip/RefundShare',[ProcessMembership::class,'process_refund_share']);
    Route::post('/Org/MemberShip/WithdrwanMembership',[ProcessMembership::class,'process_withdrw_membership']);
    Route::get('/Org/MemberShip/GetLastDivPaidDate',[ProcessMembership::class,'get_last_div_date']);
    Route::get('/Org/MemberShip/CalculateDividend',[ProcessMembership::class,'calculate_dividend']);
    Route::post('/Org/MemberShip/PostDividend',[ProcessMembership::class,'process_dividend']);

    Route::get('/Org/MemberShip/GetGrpInstData',[ProcessMembership::class,'get_grp_inst_details']);
    Route::get('/Org/MemberShip/GetGrpDesig',[ProcessMembership::class,'get_grp_desg']);
    Route::get('/Org/MemberShip/GetInstDesig',[ProcessMembership::class,'get_inst_desg']);
    Route::post('/Org/MemberShip/MapGrpInstMember',[ProcessMembership::class,'process_map_grp_inst_member']);
    Route::put('/Org/MemberShip/UpdateMapMember',[ProcessMembership::class,'process_update_map_member']);
    Route::put('/Org/MemberShip/RemoveMapMember',[ProcessMembership::class,'process_delete_map_member']);
    Route::get('/Org/MemberShip/GetGrpInstMember',[ProcessMembership::class,'get_grp_inst_member']);

    Route::get('/Org/MemberShip/GetShareLedger',[ProcessMembership::class,'process_share_ledger']);
    Route::get('/Org/MemberShip/GetMemberInfo',[ProcessMembership::class,'process_member_info']);
    Route::get('/Org/MemberShip/GetPassBookPrint',[ProcessMembership::class,'process_passbook']);
    Route::post('/Org/MemberShip/ProcessPassBookUpdate',[ProcessMembership::class,'log_last_print']);

    // membership route end here

    // Deposit Route Start Here

    Route::get('/Org/ProcessDeposit/GetProdType',[ProcessDeposit::class,'get_org_prodtype']);
    Route::get('/Org/ProcessDeposit/GetProduct',[ProcessDeposit::class,'get_org_deposit_product']);
    Route::get('/Org/ProcessDeposit/GetDuration',[ProcessDeposit::class,'get_deposit_duration']);
    Route::get('/Org/ProcessDeposit/GetOperationMode',[ProcessDeposit::class,'get_operation_mode']);
    Route::get('/Org/ProcessDeposit/GetMaturInstruction',[ProcessDeposit::class,'get_mature_instruction']);
    Route::get('/Org/ProcessDeposit/GetIntPayoutMode',[ProcessDeposit::class,'get_interest_payout']);
    Route::get('/Org/ProcessDeposit/CheckAllow',[ProcessDeposit::class,'check_allow_prd']);
    Route::get('/Org/ProcessDeposit/CheckAmount',[ProcessDeposit::class,'check_dep_amount']);
    Route::get('/Org/ProcessDeposit/CheckDuration',[ProcessDeposit::class,'check_dep_duration']);
    Route::get('/Org/ProcessDeposit/GetInttRate',[ProcessDeposit::class,'get_dep_intt_rate']);
    Route::get('/Org/ProcessDeposit/GetMaturityAmt',[ProcessDeposit::class,'get_deposit_mature']);
    Route::get('/Org/ProcessDeposit/GetPayoutAmount',[ProcessDeposit::class,'get_dep_payout_interest']);
    Route::get('/Org/ProcessDeposit/GetEcsAccount',[ProcessDeposit::class,'get_ecs_account']);
    Route::post('/Org/ProcessDeposit/AddDepositAccount',[ProcessDeposit::class,'process_deposit_account']);
    Route::get('/Org/ProcessDeposit/GetAccountDetails',[ProcessDeposit::class,'get_dep_account_data']);
    Route::get('/Org/ProcessDeposit/SearchAccount',[ProcessDeposit::class,'search_account']);
    Route::post('/Org/ProcessDeposit/PostDeposit',[ProcessDeposit::class,'process_deposit_post']);
    Route::post('/Org/ProcessDeposit/PostWithdrwan',[ProcessDeposit::class,'process_deposit_withdrwan']);
    Route::get('/Org/ProcessDeposit/GetSpecimen',[ProcessDeposit::class,'get_specimen']);
    Route::get('/Org/ProcessDeposit/GetCloseData',[ProcessDeposit::class,'get_close_acct_Data']);
    Route::get('/Org/ProcessDeposit/GetMatureData',[ProcessDeposit::class,'get_mature_data']);
    Route::get('/Org/ProcessDeposit/CalClosingInterest',[ProcessDeposit::class,'calculate_closing_interest']);
    Route::post('/Org/ProcessDeposit/PostCloseAccount',[ProcessDeposit::class,'process_close_account']);
    Route::get('/Org/ProcessDeposit/CalMatureInterest',[ProcessDeposit::class,'calculate_mature_interest']);
    Route::get('/Org/ProcessDeposit/CalBonusInterest',[ProcessDeposit::class,'calculate_bonus_intt']);
    Route::post('/Org/ProcessDeposit/MatureAccount',[ProcessDeposit::class,'process_mature_account']);
    Route::post('/Org/ProcessDeposit/ProcessRenewal',[ProcessDeposit::class,'process_account_renewal']);
    Route::get('/Org/ProcessDeposit/GetPayoutAccount',[ProcessDeposit::class,'get_payout_account']);
    Route::post('/Org/ProcessDeposit/ProcessBlkIntPayout',[ProcessDeposit::class,'process_blkintt_payout']);
    Route::post('/Org/ProcessDeposit/ProcessSingleInttPayout',[ProcessDeposit::class,'process_singintt_payout']);
    Route::get('/Org/ProcessDeposit/GetBalance',[ProcessDeposit::class,'get_account_balance']);
    Route::get('/Org/ProcessDeposit/SearchOnlySavings',[ProcessDeposit::class,'only_savings_account']);
    Route::post('/Org/ProcessDeposit/UploadSpeciman',[ProcessDeposit::class,'process_specimen']);
    Route::get('/Org/ProcessDeposit/GetChequeAccount',[ProcessDeposit::class,'get_cheque_acct']);
    Route::post('/Org/ProcessDeposit/ProcessChequeBook',[ProcessDeposit::class,'process_cheque_book']);
    Route::get('/Org/ProcessDeposit/CheckCheque',[ProcessDeposit::class,'check_cheque']);
    Route::get('/Org/ProcessDeposit/GetStatusAcctData',[ProcessDeposit::class,'get_acct_sts_data']);
    Route::put('/Org/ProcessDeposit/UpdateAcctStatus',[ProcessDeposit::class,'update_acct_status']);
    Route::get('/Org/ProcessDeposit/GetAcctStatus',[ProcessDeposit::class,'get_status_option']);
    Route::get('/Org/ProcessDeposit/GetOperateProduct',[ProcessDeposit::class,'get_oper_prod']);
    Route::get('/Org/ProcessDeposit/Interest/CheckParam',[ProcessDeposit::class,'check_int_param']);
    Route::get('/Org/ProcessDeposit/Interest/RunProcess',[ProcessDeposit::class,'run_intt_cal']);
    Route::post('/Org/ProcessDeposit/Interest/PostLedger',[ProcessDeposit::class,'process_dep_interest']);
    Route::get('/Org/ProcessDeposit/Charge/GetType',[ProcessDeposit::class,'get_charge_type']);
    Route::get('/Org/ProcessDeposit/Charge/GetParam',[ProcessDeposit::class,'get_charge_param']);
    Route::get('/Org/ProcessDeposit/Charge/GetList',[ProcessDeposit::class,'get_charge_list']);
    Route::post('/Org/ProcessDeposit/Charge/PostLedger',[ProcessDeposit::class,'process_charge_deduct']);

    Route::get('/Org/ProcessDeposit/GetLedger',[ProcessDeposit::class,'process_ledger']);
    Route::get('/Org/ProcessDeposit/GetPassBookPrint',[ProcessDeposit::class,'process_passbook']);
    Route::post('/Org/ProcessDeposit/ProcessPassBookUpdate',[ProcessDeposit::class,'log_last_print']);
    Route::get('/Org/ProcessDeposit/GetCertificate',[ProcessDeposit::class,'process_certificate']);

    // Deposit Route End Here

    // Loan Route Start Here
    
    Route::get('/Org/ProcessLoan/GetProdType',[ProcessLoan::class,'get_prod_type']);
    Route::get('/Org/ProcessLoan/GetMemberInfo',[ProcessLoan::class,'get_member_info']);
    Route::get('/Org/ProcessLoan/GetProduct',[ProcessLoan::class,'get_loan_product']);
    Route::get('/Org/ProcessLoan/CheckProdEligible',[ProcessLoan::class,'check_prod_eligble']);
    Route::get('/Org/ProcessLoan/GetDuration',[ProcessLoan::class,'get_prod_duration']);
    Route::get('/Org/ProcessLoan/GetRepayMode',[ProcessLoan::class,'get_prod_repay_mode']);
    Route::get('/Org/ProcessLoan/CheckAmount',[ProcessLoan::class,'check_appl_amount']);
    Route::get('/Org/ProcessLoan/CheckDuration',[ProcessLoan::class,'check_duration']);
    Route::get('/Org/ProcessLoan/GetLoanPurpose',[ProcessLoan::class,'get_loan_purpose']);
    Route::get('/Org/ProcessLoan/GetEmi',[ProcessLoan::class,'get_emi_amount']);
    Route::get('/Org/ProcessLoan/EligibleLoan',[ProcessLoan::class,'chek_loan_eligible']);
    Route::get('/Org/ProcessLoan/CheckLoanSecurity',[ProcessLoan::class,'get_secure_prod_list']);
    Route::get('/Org/ProcessLoan/GetLoanSecurityProd',[ProcessLoan::class,'get_loan_sec_prod']);
    Route::get('/Org/ProcessLoan/GetSecurityType',[ProcessLoan::class,'get_security_type']);
    Route::get('/Org/ProcessLoan/GetDeductionList',[ProcessLoan::class,'get_ln_ded_list']);
    Route::post('/Org/ProcessLoan/AddApplication',[ProcessLoan::class,'process_loan_application']);
    Route::get('/Org/ProcessLoan/GetDisbList',[ProcessLoan::class,'get_pending_disb_list']);
    Route::get('/Org/ProcessLoan/SearchAccount',[ProcessLoan::class,'search_account']);
    Route::get('/Org/ProcessLoan/GenerateSchdule',[ProcessLoan::class,'generate_schdule']);
    Route::get('/Org/ProcessLoan/DIsbShareDepBalance',[ProcessLoan::class,'get_dep_share_balance']);
    Route::get('/Org/ProcessLoan/GetDisbNeedAmount',[ProcessLoan::class,'get_disb_cal_amount']);
    Route::post('/Org/ProcessLoan/DisburseLoan',[ProcessLoan::class,'process_loan_disburse']);
    Route::get('/Org/ProcessLoan/GetRepayData',[ProcessLoan::class,'get_repay_data']);
    Route::post('/Org/ProcessLoan/PostRepay',[ProcessLoan::class,'process_loan_repayment']);
    
    Route::get('/Org/ProcessLoan/GetLoanGurrSec',[ProcessLoan::class,'get_loan_gur_sec']);
    Route::post('/Org/ProcessLoan/ReleaseGurantor',[ProcessLoan::class,'release_gurantor']);

    Route::get('/Org/ProcessLoan/GetLedger',[ProcessLoan::class,'process_ledger']);
    Route::get('/Org/ProcessLoan/GetPassBook',[ProcessLoan::class,'process_passbook']);
    Route::post('/Org/ProcessLoan/UpdatePassBook',[ProcessLoan::class,'log_last_print']);

    // Loan Route End Here

    // Bank Route Start Here

    Route::get('/Org/ProcessBankAccount/GetAccountType',[ProcessBankAccount::class,'get_account_type']);
    Route::get('/Org/ProcessBankAccount/GetGl',[ProcessBankAccount::class,'get_bank_gl']);
    Route::post('/Org/ProcessBankAccount/AddAccount',[ProcessBankAccount::class,'process_bank_account']);
    Route::put('/Org/ProcessBankAccount/UpdateAccount',[ProcessBankAccount::class,'process_update_bank_account']);
    Route::get('/Org/ProcessBankAccount/GetAccount',[ProcessBankAccount::class,'get_bank_account']);
    Route::get('/Org/ProcessBankAccount/GetBalance',[ProcessBankAccount::class,'get_bank_balance']);
    Route::post('/Org/ProcessBankAccount/Deposit',[ProcessBankAccount::class,'process_bank_deposit']);
    Route::post('/Org/ProcessBankAccount/Withdrwan',[ProcessBankAccount::class,'process_bank_withdrwan']);
    Route::post('/Org/ProcessBankAccount/Transfer',[ProcessBankAccount::class,'process_bank_transfer']);
    Route::post('/Org/ProcessBankAccount/CloseAccount',[ProcessBankAccount::class,'process_close_account']);

    Route::get('/Org/ProcessBankAccount/GetLedger',[ProcessBankAccount::class,'process_bank_ledger']);

    // Bank Route End Here

    // Voucher Entry Route Start Here

    Route::get('/Org/ProcessVoucherEntry/GetAcctType',[ProcessVoucherEntry::class,'get_acct_type']);
    Route::get('/Org/ProcessVoucherEntry/GetMainHead',[ProcessVoucherEntry::class,'get_main_head']);
    Route::get('/Org/ProcessVoucherEntry/GetSubHead',[ProcessVoucherEntry::class,'get_sub_head']);
    Route::get('/Org/ProcessVoucherEntry/SearchLedger',[ProcessVoucherEntry::class,'search_ledger']);

    Route::get('/Org/ProcessVoucherEntry/GetSubHead',[ProcessVoucherEntry::class,'get_head_list']);
    Route::get('/Org/ProcessVoucherEntry/GetLedgerList',[ProcessVoucherEntry::class,'get_ledger_list']);
    Route::get('/Org/ProcessVoucherEntry/GetLedger',[ProcessVoucherEntry::class,'get_ledger']);
    Route::get('/Org/ProcessVoucherEntry/GetSubLedger',[ProcessVoucherEntry::class,'get_sub_ledger_list']);
    Route::get('/Org/ProcessVoucherEntry/GetSubLedgerBalance',[ProcessVoucherEntry::class,'get_subledger_balance']);
    Route::post('/Org/ProcessVoucherEntry/PostVoucher',[ProcessVoucherEntry::class,'process_voucher_posting']);
    Route::get('/Org/ProcessVoucherEntry/GetAdjLedgerList',[ProcessVoucherEntry::class,'get_adj_ledger_list']);
    Route::post('/Org/ProcessVoucherEntry/PostAdjVoucher',[ProcessVoucherEntry::class,'process_adj_voucher']);
    Route::post('/Org/ProcessVoucherEntry/PostProvision',[ProcessVoucherEntry::class,'process_provision']);

    // Voucher Entry Route End Here

    // Investment Route Start Here

    Route::get('/Org/ProcessInvestment/GetAccountType',[ProcessInvestment::class,'get_account_type']);
    Route::get('/Org/ProcessInvestment/GetInvestType',[ProcessInvestment::class,'get_invest_type']);
    Route::get('/Org/ProcessInvestment/GetDuration',[ProcessInvestment::class,'get_invest_duration']);
    Route::get('/Org/ProcessInvestment/GetInterestType',[ProcessInvestment::class,'get_interest_type']);
    Route::get('/Org/ProcessInvestment/CalMatureValue',[ProcessInvestment::class,'calculate_mature_val']);
    Route::get('/Org/ProcessInvestment/GetLedger',[ProcessInvestment::class,'get_invest_ledger']);
    Route::post('/Org/ProcessInvestment/AddAccount',[ProcessInvestment::class,'process_invest_account']);
    Route::get('/Org/ProcessInvestment/AccountList',[ProcessInvestment::class,'get_account_list']);
    Route::post('/Org/ProcessInvestment/InterestPost',[ProcessInvestment::class,'process_intt_posting']);
    Route::post('/Org/ProcessInvestment/InstallmentPost',[ProcessInvestment::class,'processs_installment_post']);
    Route::get('/Org/ProcessInvestment/GetInvestInfo',[ProcessInvestment::class,'get_invest_info']);
    Route::post('/Org/ProcessInvestment/ProcessRenewal',[ProcessInvestment::class,'process_renewal']);
    Route::post('/Org/ProcessInvestment/CalInterest',[ProcessInvestment::class,'calculate_interest']);
    Route::post('/Org/ProcessInvestment/CloseAccount',[ProcessInvestment::class,'process_close_account']);

    Route::get('/Org/ProcessInvestment/GetInvestLedger',[ProcessInvestment::class,'process_ledger']);

    // Investment Route End Here

    // Borrowings Route Start Here

    Route::get('/Org/ProcessBorrowings/GetProdType',[ProcessBorrowings::class,'get_prod_type']);
    Route::get('/Org/ProcessBorrowings/GetRepayMode',[ProcessBorrowings::class,'get_repay_mode']);
    Route::get('/Org/ProcessBorrowings/GetLedger',[ProcessBorrowings::class,'get_ledger']);
    Route::post('/Org/ProcessBorrowings/AddAccount',[ProcessBorrowings::class,'process_account']);
    Route::get('/Org/ProcessBorrowings/GetAccountList',[ProcessBorrowings::class,'get_account_list']);
    Route::get('/Org/ProcessBorrowings/GetAcctInfo',[ProcessBorrowings::class,'get_account_info']);
    Route::post('/Org/ProcessBorrowings/Disburse',[ProcessBorrowings::class,'process_disburse']);
    Route::post('/Org/ProcessBorrowings/Repayment',[ProcessBorrowings::class,'process_repayment']);

    Route::get('/Org/ProcessBorrowings/GetBorrowLedger',[ProcessBorrowings::class,'process_ledger']);

    // Borrowings Route End Here

    // Opening Entry Route Start Here

    Route::post('/Org/ProcessOpening/Membership',[ProcessOpening::class,'process_opn_membership']);
    Route::post('/Org/ProcessOpening/DepositAccount',[ProcessOpening::class,'process_deposit_account']);
    Route::post('/Org/ProcessOpening/Investment',[ProcessOpening::class,'process_investment']);
    Route::post('/Org/ProcessOpening/BankAccount',[ProcessOpening::class,'process_bank_acct']);
    Route::post('/Org/ProcessOpening/BankBorrowings',[ProcessOpening::class,'process_borrowings']);
    Route::post('/Org/ProcessOpening/LoanAccount',[ProcessOpening::class,'process_member_loan']);
    Route::get('/Org/ProcessOpening/GetAcctMainHead',[ProcessOpening::class,'get_acct_main_head']);
    Route::get('/Org/ProcessOpening/GetSubHead',[ProcessOpening::class,'get_acct_sub_head']);
    Route::get('/Org/ProcessOpening/GetLedger',[ProcessOpening::class,'get_acct_ledger']);
    Route::post('/Org/ProcessOpening/AddAcctBalance',[ProcessOpening::class,'process_acct_opn_balance']);
    Route::get('/Org/ProcessOpening/GetBranchList',[ProcessOpening::class,'get_org_branch_list']);
    Route::post('/Org/ProcessOpening/OpnDenomBranch',[ProcessOpening::class,'process_denom_opening']);

    // Opening Entry Route End Here

    // Financial Report Route Start Here
    
    Route::get('/Org/FinancialReporting/Glbalancing',[ProcessFinancialReport::class,'process_gl_balancing']);
    Route::get('/Org/FinancialReporting/GetDayBook',[ProcessFinancialReport::class,'process_daybook']);
    Route::get('/Org/FinancialReporting/GetCashBalance',[ProcessFinancialReport::class,'process_cash_balance']);
    Route::get('/Org/FinancialReporting/GetCashAcct',[ProcessFinancialReport::class,'process_cash_acct']);
    Route::get('/Org/FinancialReporting/GetCashBook',[ProcessFinancialReport::class,'process_cash_book']);
    Route::get('/Org/FinancialReporting/GetAcctLedger',[ProcessFinancialReport::class,'get_acct_ledger']);
    Route::get('/Org/FinancialReporting/GenereateAcctLedger',[ProcessFinancialReport::class,'genereate_ledger']);
    Route::get('/Org/FinancialReporting/GetVoucherList',[ProcessFinancialReport::class,'get_voucher_list']);
    Route::get('/Org/FinancialReporting/GetVoucherDetails',[ProcessFinancialReport::class,'get_voucher_details']);
    Route::get('/Org/FinancialReporting/GenereateTrailBalance',[ProcessFinancialReport::class,'process_trail_balance']);
    Route::get('/Org/FinancialReporting/GenereatePlAccount',[ProcessFinancialReport::class,'process_pl_account']);
    Route::get('/Org/FinancialReporting/GenereatePlAppropriation',[ProcessFinancialReport::class,'process_pl_appropriation']);
    Route::get('/Org/FinancialReporting/GenereateBalancesheet',[ProcessFinancialReport::class,'process_balancesheet']);
    Route::get('/Org/FinancialReporting/GetScrollUser',[ProcessFinancialReport::class,'get_scroll_user']);
    Route::get('/Org/FinancialReporting/GetUserScroll',[ProcessFinancialReport::class,'process_user_scroll']);
    Route::get('/Org/FinancialReporting/SubrLedger',[ProcessFinancialReport::class,'process_sub_ledger']);

    // Financial Report Route End Here

    // Modulewise Report Route Start Here

    // share
    Route::get('/OrgSetup/GetMemberType',[ProcessModuleReport::class,'get_member_type']);
    Route::get('/Org/ProcessModuleReport/Membership/GetReportType',[ProcessModuleReport::class,'get_mem_report_type']);
    Route::get('/Org/ProcessModuleReport/Membership/MemberRegister',[ProcessModuleReport::class,'process_member_register']);
    Route::get('/Org/ProcessModuleReport/Membership/TransRegister',[ProcessModuleReport::class,'process_member_trans_register']);
    Route::get('/Org/ProcessModuleReport/Membership/WithdrwanRegister',[ProcessModuleReport::class,'process_member_withdrw_register']);
    Route::get('/Org/ProcessModuleReport/Membership/GetDetailedList',[ProcessModuleReport::class,'process_member_detailedlist']);
    Route::get('/Org/ProcessModuleReport/Membership/GetDividendList',[ProcessModuleReport::class,'process_member_dividendlist']);
    Route::get('/Org/ProcessModuleReport/Membership/GetReceipts',[ProcessModuleReport::class,'process_share_receipt']);

    // end share

    // deposit start
    
    Route::get('/Org/ProcessModuleReport/Deposit/GetReportType',[ProcessModuleReport::class,'get_dep_report_type']);
    Route::get('/Org/ProcessModuleReport/Deposit/GetProduct',[ProcessModuleReport::class,'get_deposit_product']);
    Route::get('/Org/ProcessModuleReport/Deposit/OpeningRegister',[ProcessModuleReport::class,'process_dep_open_register']);
    Route::get('/Org/ProcessModuleReport/Deposit/TransRegister',[ProcessModuleReport::class,'process_dep_trans_register']);
    Route::get('/Org/ProcessModuleReport/Deposit/CloseRegister',[ProcessModuleReport::class,'process_dep_close_register']);
    Route::get('/Org/ProcessModuleReport/Deposit/GetDetailedlist',[ProcessModuleReport::class,'process_dep_detailedlist']);
    Route::get('/Org/ProcessModuleReport/Deposit/GetInterestList',[ProcessModuleReport::class,'process_interest_list']);
    Route::get('/Org/ProcessModuleReport/Deposit/GetReceipt',[ProcessModuleReport::class,'process_deposit_receipt']);
    // deposit end

    // Loan Start
    Route::get('/Org/ProcessModuleReport/Loan/GetProduct',[ProcessModuleReport::class,'get_loan_product']);
    Route::get('/Org/ProcessModuleReport/Loan/GetReportType',[ProcessModuleReport::class,'get_ln_report_type']);
    Route::get('/Org/ProcessModuleReport/Loan/GetDisburseRegister',[ProcessModuleReport::class,'process_ln_disb_register']);
    Route::get('/Org/ProcessModuleReport/Loan/GetRepayRegister',[ProcessModuleReport::class,'process_ln_repay_register']);
    Route::get('/Org/ProcessModuleReport/Loan/GetDetailedList',[ProcessModuleReport::class,'process_loan_detailedlist']);
    Route::get('/Org/ProcessModuleReport/Loan/GetReceipt',[ProcessModuleReport::class,'process_loan_receipt']);
    Route::get('/Org/ProcessModuleReport/Loan/GuranteerDetails',[ProcessModuleReport::class,'process_guranteer_details']);
    Route::get('/Org/ProcessModuleReport/Loan/DefaultReport',[ProcessModuleReport::class,'process_default_report']);
    Route::get('/Org/ProcessModuleReport/Loan/CurrOdLedger',[ProcessModuleReport::class,'process_curr_od_ledger']);

    // Loan End Here

    // Bank Start Here
    
    Route::get('/Org/ProcessModuleReport/Bank/GetReportType',[ProcessModuleReport::class,'get_bank_report_type']);
    Route::get('/Org/ProcessModuleReport/Bank/GetDetailedList',[ProcessModuleReport::class,'process_bank_detailedlist']);
    
    // Bank End Here

    // Investment Start Here

    Route::get('/Org/ProcessModuleReport/Investment/GetReportType',[ProcessModuleReport::class,'get_invest_report_type']);
    Route::get('/Org/ProcessModuleReport/Investment/GetDetailedList',[ProcessModuleReport::class,'process_invest_detailedlist']);
    
    // Investment End Here

    // Borrowings Module Start

     Route::get('/Org/ProcessModuleReport/Borrowings/GetReportType',[ProcessModuleReport::class,'get_borrow_report_type']);
     Route::get('/Org/ProcessModuleReport/Borrowings/GetDetailedList',[ProcessModuleReport::class,'process_borrow_detailedlist']);   

    // Borrowings Module End Here
    // Modulewise Route End Here

    // Rectification Route Start Here
        
        // Membership Start 

            Route::get('/Org/ProcessRectify/Membership/GetRectifyType',[ProcessRectify::class,'get_mem_rectify_drop']);
            Route::get('/Org/ProcessRectify/Membership/GetRectifyData',[ProcessRectify::class,'get_mem_rec_data']);
            Route::post('/Org/ProcessRectify/Membership/ProcessRectify',[ProcessRectify::class,'process_mem_rectify']);

        // Membership End

        // Deposit Start

            Route::get('/Org/ProcessRectify/Deposit/GetRectifyType',[ProcessRectify::class,'get_dep_rectify_type']);
            Route::get('/Org/ProcessRectify/Deposit/GetRectifyData',[ProcessRectify::class,'get_dep_rec_data']);
            Route::post('/Org/ProcessRectify/Deposit/ProcessRectify',[ProcessRectify::class,'process_dep_rectify']);

        // Deposit End
    // Rectification Route End Here

    // Approval Route Start

        Route::get('/Org/ProcessApproval/Kyc/GetList',[ProcessApprovel::class,'get_apprv_list']);
        Route::put('/Org/ProcessApproval.Kyc/ApprvApplication',[ProcessApprovel::class,'process_kyc_approve']);

        Route::get('/Org/ProcessApproval/Membership/GetList',[ProcessApprovel::class,'get_mem_apprv_list']);
        Route::get('/Org/ProcessApproval/Membership/GetDtls',[ProcessApprovel::class,'get_mem_apprv_dtls']);

        Route::get('/Org/ProcessApproval/Deposit/GetList',[ProcessApprovel::class,'get_dep_apprv_list']);
        Route::get('/Org/ProcessApproval/Deposit/GetDetails',[ProcessApprovel::class,'get_dep_apprv_dtls']); 
        Route::put('/Org/ProcessApproval/Deposit/ApprvReject',[ProcessApprovel::class,'process_dep_trn_apprv']);   

        Route::put('/Org/ProcessApproval/Transactions/ApprvReject',[ProcessApprovel::class,'process_txn_apprv_reject']);

        // Banking
        Route::get('/Org/ProcessApproval/Banking/GetList',[ProcessApprovel::class,'get_bank_apprv_list']);
        Route::get('/Org/ProcessApproval/Banking/GetDetails',[ProcessApprovel::class,'get_bank_apprv_dtls']);
        Route::put('/Org/ProcessApproval/Banking/ApprvReject',[ProcessApprovel::class,'process_bank_trn_apprv']);

        // Investment
        Route::get('/Org/ProcessApproval/Investment/GetList',[ProcessApprovel::class,'get_invest_apprv_list']);
        Route::get('/Org/ProcessApproval/Investment/GetDetails',[ProcessApprovel::class,'get_invest_apprv_dtls']);
        Route::put('/Org/ProcessApproval/Investment/ApprvReject',[ProcessApprovel::class,'process_invest_trn_apprv']);

        // Borrowings
        Route::get('/Org/ProcessApproval/Borrowings/GetList',[ProcessApprovel::class,'get_borrow_apprv_list']);
        Route::put('/Org/ProcessApproval/Borrowings/ApprvReject',[ProcessApprovel::class,'process_borrow_trn_apprv']);

        // Voucher
        Route::get('/Org/ProcessApproval/Voucher/GetList',[ProcessApprovel::class,'get_vouch_apprv_list']);
        Route::get('/Org/ProcessApproval/Voucher/GetDetails',[ProcessApprovel::class,'get_vouc_detsils']);

        // Loan
        Route::get('/Org/ProcessApproval/Loan/GetList',[ProcessApprovel::class,'get_loan_apprv_list']);
        Route::get('/Org/ProcessApproval/Loan/GetDetails',[ProcessApprovel::class,'get_loan_apprv_dtls']);
        Route::put('/Org/ProcessApproval/Loan/ApprvReject',[ProcessApprovel::class,'process_loan_trn_apprv']);
    // Approval Route End




    // Trading Route Start Here

    // master setup
    Route::post('/Org/Trading/AddItemUnit',[ProcessTrading::class,'process_add_item_unit']);
    Route::get('/Org/Trading/GetItemUnit',[ProcessTrading::class,'get_item_unit']);
    Route::put('/Org/Trading/UpdateItemUnit',[ProcessTrading::class,'process_update_item_unit']);
    Route::post('/Org/Trading/AddItemBrand',[ProcessTrading::class,'process_add_item_brand']);
    Route::get('/Org/Trading/GetItemBrand',[ProcessTrading::class,'get_item_brand']);
    Route::put('/Org/Trading/UpdateItemBrand',[ProcessTrading::class,'process_update_item_brand']);
    Route::post('/Org/Trading/AddItemCategory',[ProcessTrading::class,'process_add_item_category']);
    Route::get('/Org/Trading/GetItemCategory',[ProcessTrading::class,'get_item_category']);
    Route::put('/Org/Trading/UpdateItemCategory',[ProcessTrading::class,'process_update_item_category']);
    Route::post('/Org/Trading/AddItemSubCategory',[ProcessTrading::class,'process_add_item_subcategory']);
    Route::get('/Org/Trading/GetItemSubCategory',[ProcessTrading::class,'get_item_subcategory']);
    Route::put('/Org/Trading/UpdateItemSubCategory',[ProcessTrading::class,'process_update_item_subcategory']);
    Route::post('/Org/Trading/AddItemWhareHouse',[ProcessTrading::class,'process_add_item_warehouse']);
    Route::get('/Org/Trading/GetItemWhareHouse',[ProcessTrading::class,'get_item_warehouse']);
    Route::put('/Org/Trading/UpdateItemWhareHouse',[ProcessTrading::class,'process_update_item_warehouse']);
    Route::get('/Org/Trading/GetPartyType',[ProcessTrading::class,'get_party_type']);
    Route::post('/Org/Trading/AddTradingParty',[ProcessTrading::class,'process_add_trading_party']);
    Route::get('/Org/Trading/GetTradingParty',[ProcessTrading::class,'get_trading_party']);
    Route::put('/Org/Trading/UpdateTradingParty',[ProcessTrading::class,'process_update_trading_party']);
    Route::post('/Org/Trading/AddItemGSTHSN',[ProcessTrading::class,'process_add_item_gst_hsn']);
    Route::get('/Org/Trading/GetItemGSTHSN',[ProcessTrading::class,'get_item_gst_hsn']);
    Route::put('/Org/Trading/UpdateItemGSTHSN',[ProcessTrading::class,'process_update_item_gst_hsn']);
    Route::get('/Org/Trading/GetItemCatwiseSubCat',[ProcessTrading::class,'get_item_catwise_subcat']);
    Route::get('/Org/Trading/GetItemSaleLedger',[ProcessTrading::class,'get_item_sale_ledger']);
    Route::get('/Org/Trading/GetItemPurchaseLedger',[ProcessTrading::class,'get_item_purchase_ledger']);
    Route::post('/Org/Trading/AddItem',[ProcessTrading::class,'process_add_item']);
    Route::get('/Org/Trading/GetItem',[ProcessTrading::class,'get_item_list']);
    Route::put('/Org/Trading/UpdateItem',[ProcessTrading::class,'process_update_item']);
    Route::get('/Org/Trading/GetItemwiseUnit',[ProcessTrading::class,'get_itemwise_unit']);
    Route::post('/Org/Trading/PushItemOpeningSTock',[ProcessTrading::class,'process_push_item_opening_stock']);
    Route::get('/Org/Trading/GetTypewiseParty',[ProcessTrading::class,'get_typewise_party']);
    Route::post('/Org/Trading/AddChalan',[ProcessTrading::class,'process_add_chalan']);
    Route::get('/Org/Trading/GetChalan',[ProcessTrading::class,'get_chalan_list']);
    Route::put('/Org/Trading/UpdateChalan',[ProcessTrading::class,'process_update_chalan']);
});

// user route end here