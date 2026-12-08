# PRE-01 Validation and Implementation Report

7 December 2026 · Plugin System Development

## 1. Executive summary

**VERIFIED WITH CONDITIONS — OWNER EVIDENCE PENDING.** PHP CLI, wrappers and development tooling were verified. All three authorized verifier defects were corrected and tested. Mandatory current integrated-terminal, live Apache/web PHP and authenticated MariaDB evidence remains outstanding.

| Component | Historical expected | Actual | Source | Status | Difference and disposition |
|---|---|---|---|---|---|
| PHP CLI | 8.4.27 XAMPP2 | 8.4.27 XAMPP2, CLI x64 ZTS | PHP_BINARY and -v | PASS | Matches |
| PHP Web | Approved XAMPP2 | Unavailable | Socket permission and live process inspection | BLOCKED | Current web evidence needed |
| Apache | 2.4.65 XAMPP2 | On-disk 2.4.65; live identity unavailable | httpd -V and process inspection | UNVERIFIED | Live process and routing remain pending |
| MariaDB | 10.11.16 XAMPP2 | Client 10.11.16; live server unavailable | mysql --version and process inspection | BLOCKED | Authenticate through approved owner session |
| Composer | 2.10.3 | 2.10.3 with PHP 8.4.27, XAMPP2 | Wrapper --version | PASS | Matches |
| Node.js | v24.15.0 | v24.15.0 x64 | node -p | PASS | Matches |
| npm | 11.12.1 | 11.12.1 | npm.cmd --version | PASS | Matches |
| Git | 2.52.0.windows.1 | 2.52.0.windows.1 | git --version | PASS | Matches |
| PowerShell | ENV-01 Core 7.7.0; owner terminal edition unspecified | Core 7.7.0 Windows mode, Desktop 5.1.26100.9711 focused child | PSVersionTable and controlled helper probes | PASS for command contexts | Current integrated-terminal edition/mode pending |

## 2. Task identification

Plugin System Development · PRE-01 Actual Runtime Verification · 7 December 2026 · Windows/XAMPP2.

## 3. Owner authorization

The Project Owner accepted and closed ENV-01-R1 and authorized runtime verification, narrowly bounded ENV-RF01–03 verifier corrections, authenticated read-only database metadata, and one temporary loopback diagnostic subject to safety preconditions. PRE-02, PRE-03, PSD-010 and application work remain outside scope.

## 4. Authorized technical scope

Only `scripts/verify-environment.ps1` was eligible for persistent technical changes. The final diff is confined to native query quoting, extension-result gating and default PHP resolution.

## 5. Authorized documentation scope

Eight authorized governance documents were synchronized, plus this sole new report. Both historical ENV reports remain protected.

## 6. Protected project scope

138 existing files were outside the nine edited paths, including four protected technical files and all unlisted documents. See §§67–68 for checks.

## 7. Protected external environment scope

The comparison covered nine selected files per XAMPP installation and Windows hosts, plus PATH/policy metadata. Database files and runtime logs were excluded from hash inventory.

## 8. Governance documents reviewed

Reviewed AGENTS.md, both README entry points, changelog, environment/status/decisions/issues/open requirements, both ENV reports, roadmap index/register/matrix, readiness, findings, gates and PSD-010 handoff. Inspected all five technical files and applicable standards references.

## 9. Historical ENV-01 baseline

Historical ENV-01 consolidated record: 58/58 tests, 140/140 criteria and 4/4 findings verified. Historic verifier exit 2 was 0 failures, 1 warning, 3 unverified and 0 blocked.

## 10. Historical ENV-01-R1 baseline

ENV-01-R1 owner acceptance and closure recorded. Its baseline was 126/126 criteria and 147 final workspace files, with 137 protected files matched. Three owner terminal results were accepted for ENV-01; they are historical for PRE-01.

## 11. Initial workspace identity

`Get-Location` confirmed `C:\newserver\xampp2\htdocs\psd`.

## 12. Initial file inventory

147 initial files enumerated, matching ENV-01-R1. No Laravel application or Git repository was introduced.

## 13. Initial file hash register

| Path | Initial SHA-256 |
|---|---|
| `.vscode/settings.json` | `81CE0D290FFB1395670C3CE05A6867A921D141AB57DDD033C5D5CB2A195A81D4` |
| `AGENTS.md` | `29C61EE2EE9890AE5AF673E972C197BA775EF41529D7D65664E3C96925925C32` |
| `CHANGELOG.md` | `D706D9D9C4B8D424B17CA7FC388E04DF3E3E4EC5FEC3939876CDD293F4C5C5DC` |
| `README.md` | `3066E0569AD4EE9AFD1410D105E6A566F39CE0343250DAB15197B44D4586E77E` |
| `docs/DECISION_REGISTER.md` | `A2B871359F8F212CC0711264F89E6B802F99ABAE78C4F8F718472AFEE5FC1135` |
| `docs/ENVIRONMENT_SETUP.md` | `0F8AA083DA793AC79979C38462D7397D66DE190D076B4E6737EF8AC7723632E1` |
| `docs/KNOWN_ISSUES.md` | `6965223A012A90FE793EBD25380904CC128F824E71C3FBFA51001F5FD33C0D6C` |
| `docs/OPEN_REQUIREMENTS_DECISIONS.md` | `F0EA41649E229533935D01F6333F91A5193FBEB6B3A5A7FB8E33D06CD6C59843` |
| `docs/PROJECT_STATUS.md` | `CF553047D1E07898EB056F3B7A8D90EAF16E8E7C55AA48A7E3C256A37C03371C` |
| `docs/README.md` | `99123DD299BB37C5B2BE5844AB4A68BCEF6D0BDBC852B1924937631C02D97F04` |
| `docs/REQUIREMENTS_TRACEABILITY_MATRIX.md` | `62393A03071B9C14AE2DBFBAE5A1C5EAC7C1CCAF1B594C27ECE4BD54A0480F30` |
| `docs/SRS.md` | `1FB4760C4A95E5F9FC9C35A27DEA9D8509DB23581DA108B7CEF1473BE32B7250` |
| `docs/USE_CASES.md` | `F30D4C2909B9CBBB813031C960CDCBA0DE8B4FE26518AD56D462068C83B69C8C` |
| `docs/architecture/ARCHITECTURE_TRACEABILITY.md` | `AE91159A817ACBF2EA157FD4990547CB4F4BC65CC45E058325A08C48C667D227` |
| `docs/architecture/DEPLOYMENT_ARCHITECTURE.md` | `6C9892151DE0C39E7D0F7ACFB5F9B1F07FC024931B2B0158640798C52142FDBE` |
| `docs/architecture/LICENSING_ARCHITECTURE.md` | `F116FA493ECB6B8E2B364DFB6910D19325555BBD620C8A9E15F28D4CA2A3DCC1` |
| `docs/architecture/MODULE_ARCHITECTURE.md` | `4BA1B1ED2256FA34D59973034F4950DDAE118E7AAD4AF7E1D9DB33A2C43C1D60` |
| `docs/architecture/README.md` | `E7AFDCD0B2EDD18F51BC8842989869951155AB4EFCF9A05B63BF957107741DE5` |
| `docs/architecture/SECURITY_ARCHITECTURE.md` | `64CB3DA1383D77EACDE3364DB5FB0AF4A5FED5F30B5AEAC7C709369AB7B37196` |
| `docs/architecture/SYSTEM_ARCHITECTURE.md` | `50448B1CE0E7185D809C3060900FD79B6BC90849FE45096985E1F2632165967D` |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE.md` | `3B8943D087DA289E75BB6226B42C706A72BE5424DAB0567DBE47FD6E351D75E5` |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE_TRACEABILITY.md` | `7F819EED24A48F2B121428BEB04C344B4BD67527405EC5AAE4A9554285739AE3` |
| `docs/architecture/plugins/PLUGIN_AUTHORIZATION_AND_SCOPES.md` | `4BDBF2FA842473B7E36755915910A57128BC10C3DCBEB1FFD7DA2F4C479C4723` |
| `docs/architecture/plugins/PLUGIN_CRUD_AND_UI_INTEGRATION.md` | `2D7BC915A174FA6764ECC5813DC6DC5F8E20E140E71FB9FA1E3A1BB9E1558ACD` |
| `docs/architecture/plugins/PLUGIN_DATABASE_AND_MIGRATIONS.md` | `5B5C32A92F249E36E191307CDE416E74F5839A3AA87438039ADFC42070AFB9BB` |
| `docs/architecture/plugins/PLUGIN_DEPENDENCY_AND_COMPATIBILITY.md` | `77ED3606D2A4EAE12CC8B2B296202EE9F546AC4C4ECF9E8542ABD1923C642BE5` |
| `docs/architecture/plugins/PLUGIN_DEVELOPMENT_AND_DISTRIBUTION_GUIDE.md` | `6311B87F57B8FE8D73AAD381E0D34F83E7DC69406DFDC8F999968F39CE4B3691` |
| `docs/architecture/plugins/PLUGIN_EVENTS_HOOKS_AND_SERVICES.md` | `A35559BEA3A5A3686CA6F0558013C5A3C5A11266E0EC90CD5A72B05EFFC1970C` |
| `docs/architecture/plugins/PLUGIN_EXTENSION_CONTRACTS.md` | `E1DC8569B2920D8B6DAE876444D46D66D9B7A0BCB3D674AD8AC0C4E039799A8F` |
| `docs/architecture/plugins/PLUGIN_FRONTEND_INTEGRATION.md` | `01B40D804AE713575E7F1B7C5B9A236CEFB0B28921451654AAFD9D973A74304C` |
| `docs/architecture/plugins/PLUGIN_INSTALLATION_AND_ACTIVATION.md` | `DBDAB31D00A65122E5872BA6CA00625373EF2F0918F108DA922346A1C81FD6EB` |
| `docs/architecture/plugins/PLUGIN_LICENSING_AND_ENTITLEMENTS.md` | `E5AD02F7B78FD369EE588271E3BFA97F8135E637950B252716544D20B82303A3` |
| `docs/architecture/plugins/PLUGIN_LIFECYCLE.md` | `33192BA44061E52C7BFBD0909525FEED5EB52B10AE44D029378E593EDA7FFB40` |
| `docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md` | `5B1F58C1E47434063D4ADD85BB65639413C9698C89D6D3EDD2B392FE9E6EF274` |
| `docs/architecture/plugins/PLUGIN_REGISTRY_AND_DISCOVERY.md` | `F7A3CA909395CE3792D6136450CBA1FAA137E6F17829D1CCE82AF21A4172D952` |
| `docs/architecture/plugins/PLUGIN_STRUCTURE_AND_MANIFEST.md` | `87038C61F4CDAC9A272D9EA44B0F6757F3BFDBB64BEB31EED344A1C8F7E5D437` |
| `docs/architecture/plugins/PLUGIN_UNINSTALL_AND_RETENTION.md` | `07F369DC1AC297B038B6D065DC98C4F23DFC0B77987BCF7FC9BB8156300D8E65` |
| `docs/architecture/plugins/PLUGIN_UPDATE_AND_RECOVERY.md` | `0765B4E6340CB568192DA22239927038989D610E3E93526438393EFB1C991D8B` |
| `docs/architecture/plugins/PLUGIN_VALIDATION_AND_OPEN_DECISIONS.md` | `961391EB21B2C9CED89443FA52165E4C718CBDBF76BA6205784BD647D1A46010` |
| `docs/architecture/plugins/README.md` | `09730B8B5944872EF03F7EAFD033ABC4A3495BF7F0419724520A0A24E0F29431` |
| `docs/architecture/spa/ADMIN_LAYOUT_AND_DESIGN_SYSTEM.md` | `E6D73FA13FDD2941E52B28EB3A4986AD69C7AEC7F569C7D85F0E5A4C2BFC5065` |
| `docs/architecture/spa/CRUD_FRONTEND_ARCHITECTURE.md` | `53FB8A2DF1D29A3B7D1368675ADBA68A37AA8F2C55A03600114A5BEFA49737C6` |
| `docs/architecture/spa/DYNAMIC_FRONTEND_POC_SPECIFICATION.md` | `7378907DD685F2807FA8C5DF8F8CBB8BC8BFFD180F70D434BD4974F7AD07A045` |
| `docs/architecture/spa/DYNAMIC_MENU_AND_NAVIGATION.md` | `BB5B1E9DBE413AD0297F97F0889ED26A9D1179214FFA6CAD6E44B094F6757150` |
| `docs/architecture/spa/DYNAMIC_PLUGIN_FRONTEND_ARCHITECTURE.md` | `DCE711D069A5A5E118DC1D3411B6E2C7F25BFC5C6377DBE66E764A22B2D11122` |
| `docs/architecture/spa/FORMS_TABLES_AND_USER_INTERACTIONS.md` | `0552BFA2D405D95F8FD4BCB2ABA97B87AB25D2743EF2AAE7481E47C812166F6D` |
| `docs/architecture/spa/FRONTEND_ACCESSIBILITY_LOCALIZATION_AND_PERFORMANCE.md` | `7FDBF68F6AB7A96462EA565B9EA009C2CA390181DF8A9664A76B79EC2BD1AD21` |
| `docs/architecture/spa/FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md` | `54D4C2097017FED9002C7967696801B2F16538847F455065FCCD7C2A95705803` |
| `docs/architecture/spa/FRONTEND_ASSET_VERSIONING_AND_CACHE.md` | `278666B6E5DEB724D0632135D16E276C61E64BE18121A5191A946A3F061790C4` |
| `docs/architecture/spa/FRONTEND_AUTHORIZATION_SCOPES_AND_LICENSING.md` | `8D0EF8D909220EA537F1BA8F6EF5EE7E7AA5B5EFF968F3FD794FC033EDCD5F7A` |
| `docs/architecture/spa/FRONTEND_DEVELOPMENT_AND_DEPLOYMENT.md` | `F66C979AD7DF63312AE4DFC31B322440A73B38BF3CD485E1F41AD30E88B38E7C` |
| `docs/architecture/spa/FRONTEND_ERROR_HANDLING_AND_RECOVERY.md` | `167D45C13FF1FEC7167E2F6DB34E620BFB7EF0571374D152C2023BB77ADF87B7` |
| `docs/architecture/spa/FRONTEND_SECURITY_ARCHITECTURE.md` | `66A523C36DFABC6E4F49EF9915FEC54B1CB7B2CE80DBDD367F0B130347809D8E` |
| `docs/architecture/spa/FRONTEND_STATE_AND_SESSION_ARCHITECTURE.md` | `532C958241E5956D1577D3BF8CE505FF5CC464DA904B91BB4557482B4880762F` |
| `docs/architecture/spa/FRONTEND_STRUCTURE_AND_CONTRACTS.md` | `A9F131FD78BF58F564FA2795126301FB06022479A99BDAF5A79E807A654D752D` |
| `docs/architecture/spa/INERTIA_NAVIGATION_AND_PAGE_RESOLUTION.md` | `7836B11CB11FCEA9570061837A73EE3F9EBBC37BDAF61ECB6275026AE1CB781A` |
| `docs/architecture/spa/README.md` | `471F1EC9952F644AA982F026F55A737B75523FFD3F9B4AAC04CBB89F3B794B8D` |
| `docs/architecture/spa/SHARED_COMPONENT_ARCHITECTURE.md` | `D2355DBB189B2F63591B827E4C50F0AA45BA44A47F64D382F93A4A1F8CF66E34` |
| `docs/architecture/spa/SHARED_VUE_RUNTIME_AND_FRONTEND_SDK.md` | `AF8D2A78867B568E9CF31DC05BAE81C70C443783E94F090E464C4B263BA16E45` |
| `docs/architecture/spa/SPA_ARCHITECTURE.md` | `A07FED618245B96FAEDA28B070EC0C2D18FD61133936F71468B0BFF2ADAB7A9A` |
| `docs/architecture/spa/SPA_ARCHITECTURE_TRACEABILITY.md` | `F00EFE7E2B744E037F555298A6053333D3EA3CE650DEF6CD9D2BE6971C193FFC` |
| `docs/architecture/spa/SPA_VALIDATION_AND_OPEN_DECISIONS.md` | `A49526CEDFDA1A11FBEB24B02F37FE46B655A65594F716C8FA881315607491B3` |
| `docs/database/BRANCH_MANAGEMENT_DATA_MODEL.md` | `852DEE41D32548ACD56FD290A6751C57FB3A62E93E8AC285ADB755294F8E047C` |
| `docs/database/CONCEPTUAL_DATA_MODEL.md` | `0755869E2F3593DA74743D9B21FD250035FD15F3816B8DF75826AFF56AE754CA` |
| `docs/database/DATABASE_ARCHITECTURE.md` | `89016222976A2ED32E5E267696F4DF93AA5EBCF210FAF8C11677D7144678A4E1` |
| `docs/database/DATABASE_CONSTRAINTS_AND_INDEXES.md` | `16370A6D3429D4E9EB4CE768FDA9BF5F11B8AF7ED40FE5FF012C4274AB173C1B` |
| `docs/database/DATABASE_ERD.md` | `137E54089A07A57F401EFC2A41FFAB016D85334FF267EC1E4D01811ADF7383AB` |
| `docs/database/DATABASE_MIGRATION_PLAN.md` | `A25E587960BEF14381ED61D17584B84306DC934AE292E6AD332080E9D971C41F` |
| `docs/database/DATABASE_OPEN_DESIGN_DECISIONS.md` | `ACD0AA916DF9DF978599B2D44EA3D6E34C9C9F393D01F2D0F39E9BADE6D9D757` |
| `docs/database/DATABASE_SECURITY_AND_GOVERNANCE.md` | `85D8CD9B4E36C3FDF1E4D5DD70D670F8FDD3020CF71EFCEFF782549E860D7AE2` |
| `docs/database/DATABASE_TRACEABILITY_MATRIX.md` | `0DCBAADF80918D3792B8AE03BCE6EAF161C80D994305F01EB8748334CE1063EF` |
| `docs/database/DATABASE_TRANSACTION_DESIGN.md` | `78EB6C97BBC524210674B0329835A9F112F268520A2DA7522BED9620474A951F` |
| `docs/database/DATABASE_VALIDATION_PLAN.md` | `5FEAFA51CDC8BD132B29AAA8C32FFEDB4FF179CEC061AB97F2F2529604E5C849` |
| `docs/database/DATA_DICTIONARY.md` | `07730A4CDA1F61ED1946DEFBDFF87646A52DA8C19A1D13F8F48EE5AC5D59BFE0` |
| `docs/database/LICENSING_DATA_MODEL.md` | `1B58F19C54CB76DA36076A737FAAF81A34B1E71710AFE909C547E894F693D7A6` |
| `docs/database/LOGICAL_DATA_MODEL.md` | `C2E5BF494E07DA6CE53EA913A944F83D49770F83D47B899BB8C48E12F61DFE3C` |
| `docs/database/PLUGIN_DATABASE_ARCHITECTURE.md` | `81F914D34D9A9D480F229C04FDB49672B477D65BA57DB5FCE43164418D7EA083` |
| `docs/database/README.md` | `744FEAE57F22C5C7FA6545BEE77705EC214ECAD484BA3054C41F48BC12AEDF0B` |
| `docs/plugins/BRANCH_MANAGEMENT_SRS.md` | `DBFBA47DDFB4879F041231504D32E0D532B3DEEA68667F64EFAD59ADD9875F3C` |
| `docs/roadmap/ARCHITECTURE_AND_DECISION_TRACEABILITY.md` | `B14FD7350EA64E48510A5CDB37A6ADB1F73DF6D48BE95F04F0D976ECD1B13847` |
| `docs/roadmap/COMMERCIAL_LICENSING_IMPLEMENTATION_PLAN.md` | `7523F562BF9D884B999FF30A2B2A6985C530711D1BF8CA922A0BBB358B419ACB` |
| `docs/roadmap/CRITICAL_PATH_AND_BLOCKER_ANALYSIS.md` | `27F7D4096957F36725525EF158E2BCD7E95C7C807AA7D4724D6E3F14A8F63613` |
| `docs/roadmap/DATABASE_IMPLEMENTATION_PLAN.md` | `18E13691BBE4D0FF62233B63208F5EE97A0649294F712941A7FEB5EE6785DFB1` |
| `docs/roadmap/DEVELOPMENT_WORKFLOW_AND_CHANGE_CONTROL.md` | `03BBEBB94F579D813D68873BE4C9F9C4017CE90D56321C1E06D63CEFB7B9EBF5` |
| `docs/roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md` | `C6E077764158A45BD7C9E12FE7C8A2A57EFF912FBC510EF15DEC00BD7E4D059C` |
| `docs/roadmap/ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | `7553F9F9EF5CD94375AF23BFB01A1F26F4C0C3850CDE5D3F66A70F1DE62A8584` |
| `docs/roadmap/IMPLEMENTATION_SEQUENCE.md` | `0A1116ECA41965D75C89B23FF99DC73AFF25A74E87387E823B7AEC4FABF0ECD5` |
| `docs/roadmap/MASTER_DEVELOPMENT_ROADMAP.md` | `0E2DBDAEA29E6B7E0FAB556C77301762DB9AF2C598390B5C02D5B5577F1D6729` |
| `docs/roadmap/OPEN_DECISION_RESOLUTION_PLAN.md` | `7AE93EC1F8828EFF2EDAF7251BB3130DFB815BE7FFAB89534316A9D872C13D2B` |
| `docs/roadmap/PLUGIN_AND_FRONTEND_IMPLEMENTATION_PLAN.md` | `63C807FA4B9D4332F9683D1139ADC1EA68F9863D2126F30BB248A7245890ABE6` |
| `docs/roadmap/PRE_INSTALLATION_READINESS_PLAN.md` | `386825C228869B43EEFFA55B84E81DEB3C0C33FE5FE3D7D4ADE9912BE6FBAF16` |
| `docs/roadmap/PSD_009_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | `DC2E7FA13E50F885B6396C339BBD0C70F54375FA9741B3B554B4DE789C94172E` |
| `docs/roadmap/PSD_010_HANDOFF_AND_AUTHORIZATION_CHECKLIST.md` | `0F168B17A40433BDF5FAF828EA8569983B1FEFA49C416E23E96669C4EA97146E` |
| `docs/roadmap/QUALITY_GATES_AND_DEFINITION_OF_DONE.md` | `ACA77456C4DB3FB29702FE983CB0BDDA1EE742576053C5E8080F696819AD5441` |
| `docs/roadmap/README.md` | `33D3C5769BF5AAA3562BFCB2AF74A2F816584BDA775F42564F5F9BB04D9F19FC` |
| `docs/roadmap/RELEASE_AND_MILESTONE_PLAN.md` | `2609E27795F6A626A14F7F32DF2AE8409CCF862FA2D48E23A2C3FC8423A6CF25` |
| `docs/roadmap/REQUIREMENTS_TO_TASK_TRACEABILITY.md` | `F858ACB9729866576861E44B1529A7C2A919B6EC4A62C43E18F8CB08F1D2C560` |
| `docs/roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md` | `DCA53A392D76F13CD5F25BE34E70490C0E9DB7A25CA80562B46B40B47A9E7AF0` |
| `docs/roadmap/RISK_DEPENDENCY_AND_RELEASE_READINESS_REGISTER.md` | `4B0BDAB3495DD4C8470B3489F32ACEAEB7B9F0BA9816D1224E2A07F81A30DE96` |
| `docs/roadmap/SECURITY_IMPLEMENTATION_ROADMAP.md` | `2D3F3824FFE871B045C2A8245C5D443A4D3F729D2C1F838F1FB2B9E6E4E44FF3` |
| `docs/roadmap/STANDARDS_TO_TASK_TRACEABILITY.md` | `F0255AB34B1DA7D0815F76B3E28A690CE60CBC31847C6DFE09D56A8CBF3C9355` |
| `docs/roadmap/TASK_DEPENDENCY_MATRIX.md` | `A4CE93AA5560921DF9599F384A05480B45EF5CAA94B8E5C69C2E27F2F05E35E0` |
| `docs/roadmap/TASK_REGISTER.md` | `9AF916EFC339AA1AEF5F71334D6BD50639D11E90B8F266F0F5D315AEE4B0F7C3` |
| `docs/roadmap/TESTING_AND_VALIDATION_ROADMAP.md` | `CC91D5417C49B5EB433D10868D7089190EDE1CB0DD38D56B7D3A4B355DB1EF48` |
| `docs/roadmap/WORK_BREAKDOWN_STRUCTURE.md` | `C5C140F87A6B8F7186B80A60CF3296E9611C9CE011F5C0E840308FFEC7819379` |
| `docs/security/PROTECTED_ASSETS_AND_TRUST_BOUNDARIES.md` | `B62C141384B8A366DB85F6332DACE5B654AA204E0CAFFB29B8BCF35ECDDA0479` |
| `docs/security/PSD_008_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | `915D8951D32A5BEC4CE174D4A60E9F2C281624CCE321EDE08FCEE0579E66B54A` |
| `docs/security/README.md` | `AF66FAE09EE5AE3F2874A66A93D36855E64932A35741E4CA2BBFAC6D97FE7E32` |
| `docs/security/SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md` | `263B0667E7098883CCB56BB321728D94A976C9C12F250D57F081C5B68B87A581` |
| `docs/security/SECURITY_OPEN_DECISIONS.md` | `D7F022ACF5292860FE6745882B1D7AC86205C5845F57D280542C3E108321477D` |
| `docs/security/SECURITY_RISK_REGISTER.md` | `BAE37F267E5850B2502776A8E5C530AD88D1E246E8A84EF9BF8553856D57022E` |
| `docs/security/THREAT_MODEL.md` | `059D7846BF9D681E835F4466F24569C6FC959C82F0D86EE3F4628DEB37B63677` |
| `docs/security/THREAT_SCENARIO_REGISTER.md` | `418D5AF288E1B06D7ED8D34094D557CB64B293494D369E4E324879306ECD848C` |
| `docs/standards/AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md` | `495204A050C247D1B1D5621E105E68B8A88D5ADB0177FAB36B166A35B5E73DF7` |
| `docs/standards/APPLICATION_SECURITY_STANDARDS.md` | `570061250B58F476F0625E05DDCB7FC91D20B9D593F46E467B9F950911092EF5` |
| `docs/standards/AUTHENTICATION_AND_SESSION_SECURITY.md` | `7CCBD9BBA2C17B5D05559F6B94A6D1EF44519735AC53961A064D58712D158611` |
| `docs/standards/AUTHORIZATION_AND_SCOPE_SECURITY.md` | `B37CE7E887E60999701557E26FFC30523F8288DA42C00AB41EB964FD58ABAE15` |
| `docs/standards/BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md` | `B70EBB4AB76D6152B3B06BA6E534A08E78605299732CDEB818F2BF679AE73C42` |
| `docs/standards/CODE_COMMENTS_AND_DOCUMENTATION.md` | `5465CD5C9842F054DC02E1D04FE7168561FEEB38976C4DE54484F91720E7D691` |
| `docs/standards/CODE_ORGANIZATION_AND_NAMING.md` | `991BEAA1AE569F0EF4884FB272162782D47594D6F80C11AF70DE0216E537FF06` |
| `docs/standards/CODE_REVIEW_AND_QUALITY_GATES.md` | `585C36EA0716F592A0CAE6F9E89B95D3C3E6A789693209B441482FAEA9D6DEF7` |
| `docs/standards/COMMERCIAL_LICENSING_SECURITY.md` | `4DBFA56E8A53A95B64FE586DFFA12871CC55D37CCDF982F2B8C78B1F381A6FE5` |
| `docs/standards/DATABASE_CODING_STANDARDS.md` | `12F71AE4ABBEF94A6D597B130FEC9DB03080823C75DF28C36613182E80A8C811` |
| `docs/standards/DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md` | `E04481F4AFA9157DE9522D3203E578E276BED15ABD9E19228FB78125A0F4908C` |
| `docs/standards/DATA_PROTECTION_AND_RETENTION_STANDARDS.md` | `4D72E6535FAD929F3B269A46D1774F857F4B4F6D7BD763DD66FDA7A456C8ADF2` |
| `docs/standards/DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md` | `210D2BCC302482A7A953ED0B8ECD6EBE0083B00A87A692A43F00154B12BE55EF` |
| `docs/standards/DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md` | `2A74F39B6F16D51328F69855615A3C879B5C17523F0610D4461C91C56AD0A243` |
| `docs/standards/ENGINEERING_STANDARDS.md` | `4CBF314B4FEDC4010E2E9E9A3FC6DC808B964BAF9631D9968A61769DF1A54835` |
| `docs/standards/ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md` | `0977603D22C9DA21F95B21707FE46B96C26B721B1313566BEBD04C381AD1FE43` |
| `docs/standards/FILE_API_AND_INTEGRATION_SECURITY.md` | `AE7D7FCB817DF3A4F391FB9CDC83766A451F9836F1E4E818D43E0AB22B1D293E` |
| `docs/standards/FRONTEND_SECURITY_STANDARDS.md` | `BA79971A709829F8A0ABC977BAB31EB859EF5294CBA265472A935545B621F236` |
| `docs/standards/HTML_CSS_AND_BOOTSTRAP_STANDARDS.md` | `E13B707C6BD550B280D91D8DBD089C7F2ED8716E6E5A41EF99EFD170D5576D48` |
| `docs/standards/INERTIA_AND_FRONTEND_STANDARDS.md` | `4E84F4D3EE702C60A4C62C50BA4C473F22A54D39E9887062508F42913641162A` |
| `docs/standards/JAVASCRIPT_CODING_STANDARDS.md` | `23D7DD48BDCC633C3875B049C2A97DA10DF6B3D7F31160C21831EA7921528760` |
| `docs/standards/LARAVEL_CODING_STANDARDS.md` | `C26082E41D79159592CB4444B5BB2F694773569546B854374C29182048BB0384` |
| `docs/standards/PHP_CODING_STANDARDS.md` | `83C17394D81855AEDA3808A1D2FEB9CA3E9A2906D47B4ED5711B81F04CC246D4` |
| `docs/standards/PLUGIN_DEVELOPMENT_STANDARDS.md` | `326C11CD8F72862384D33E000AD9F2F5CE37418CB5F362777D8C21A9EC3CADD2` |
| `docs/standards/PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md` | `FE78CBB3CAAED3C5E07F908A3A20909B481EA5094A33839806C4AEBD12DCF470` |
| `docs/standards/README.md` | `0921380C0408C4210F2BEE099E348770D5D0047E88BA7DA4FE99FEB7F56CDCE0` |
| `docs/standards/SECRETS_LOGGING_AND_AUDIT_STANDARDS.md` | `4CB74F7F1E3C16E9A4D0CE7379E26C04ECF8E9F12AF464222E31CD2376D24F72` |
| `docs/standards/STANDARDS_TRACEABILITY_MATRIX.md` | `11F15D6F6DCFAAF076FF5A941648586E711F1D6AC0FADEE8A837CDDFF87FDF41` |
| `docs/standards/TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md` | `A87275A79496C050726E02D6C5B7EAD5A182E8743BBEA38CFBE7C56674B10B69` |
| `docs/standards/VUE_CODING_STANDARDS.md` | `E703FD5EBE9312EAA3A7C58D5B08AEC76DDB8EE0435656BE24159D4837865269` |
| `scripts/composer.ps1` | `C47AD069D81346A98A4EB10D341BE424913E995DA5FB306A0E464187F1CC1BD4` |
| `scripts/php.ps1` | `9F6FDBD4119569A70F6D67365EE1D904DFB0C9C74FCC70BBE90E95B9FCC6F6BD` |
| `scripts/psd-env.ps1` | `1B279D2EE65FBD65AEA1A1228B8932BF160D4B9E574C88C23CDAE5B8ABF35C66` |
| `scripts/verify-environment.ps1` | `CFA5590B60054BEE89C1677829EE98B2F9115B86DC21117112EC16823501927A` |

## 14. Backup and recovery preparation

Nine original files were backed up at `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-rollback-ow4a1uvygdf` outside both XAMPP document roots and matched baseline SHA-256 before edits. Existing rollback backups were preserved.

## 15. Temporary artifact register

No disposable fixture files were created. Negative cases used inline PHP expressions, controlled objects, and child PowerShell command text. The only external write was the unique retained recovery directory and its nine copies, created before edits (§14). The Apache diagnostic was never created.

## 16. Evidence provenance methodology

Direct operational observations, code inspection, controlled inputs and historical/owner evidence are identified separately. Exit statuses are from the shell that ran each command. No authenticated SQL or HTTP data was collected.

## 17. Windows runtime baseline

Windows display version 25H2, build 26200.9711, x64 OS and x64 process.

## 18. Codex PowerShell environment

Codex shell was PowerShell Core 7.7.0 with Windows native argument mode. A child Desktop 5.1.26100.9711 was available for focused harmless query tests. Full `-File` launch in Desktop returned AuthorizationManager UnauthorizedAccess and exit 1. No policy workaround was used.

## 19. Actual VS Code integrated-terminal environment

Current actual VS Code terminal edition, versions, mode and final verifier result are awaiting owner evidence. Historical ENV-01 results did not satisfy these current checks.

## 20. Native argument-passing observations

The original double-quoted PHP argument succeeded through the Core helper and failed through the Desktop 5.1 helper and direct command. The corrected inner PHP single-quoted form reported the ext path and exit 0 in both contexts.

## 21. Command resolution inventory

Initial PHP came from XAMPP1. Activated PHP came from XAMPP2. The selected Composer launcher was `C:\ProgramData\ComposerSetup\bin\composer.bat`, Node and npm were in `C:\Program Files\nodejs`, Git was `C:\Program Files\Git\cmd\git.exe`, and Windows PowerShell was under `C:\WINDOWS\System32\WindowsPowerShell\v1.0`. The VS Code launcher was found in the owner’s Local Programs directory.

## 22. PSD activation verification

Two dot-sourced activations produced identical process PATH. `where.exe php` showed XAMPP2 before XAMPP1. Unqualified `php` reported XAMPP2 PHP_BINARY. The test process restored its incoming PATH.

## 23. Persistent PATH baseline

Original SHA-256 of UTF-8 PATH strings: Process `C79F0DA478E56CF8BE82AD561291B85BD6684514F66710D0F9BC73D6EC2BF149`, User `E8616CB0C8BDD0B4BFF9729FA617F08DF282EDBACC504C13AEACCA260CF16055`, Machine `6C724BEC6D2B25689DA7DE77EFA205F8E70E13B4AB28A1F04219336B88FA31C2`. Raw PATH was excluded. Original execution policies were `MachinePolicy=Undefined, UserPolicy=Undefined, Process=Undefined, CurrentUser=Undefined, LocalMachine=RemoteSigned`.

## 24. PHP executable identity

Approved PHP is `C:\newserver\xampp2\php\php.exe`. The explicit invocation and activated command returned the approved runtime binary; the wrapper returned the same.

## 25. PHP version and build

PHP 8.4.27 CLI (built Oct 20 2026 04:19:51), ZTS Visual C++ 2022 x64, Zend Engine 4.4.27.

## 26. PHP wrapper verification

Wrapped PHP reported the exact approved binary with exit 0 and forwarded a controlled expression returning 42 and exit 7.

## 27. Actual loaded PHP configuration

CLI `php_ini_loaded_file()` returned `C:\newserver\xampp2\php\php.ini`. The path exists and matches the approved file.

## 28. PHP extension directory

CLI `ini_get('extension_dir')` returned `C:\newserver\xampp2\php\ext`. It exists and both available native argument contexts returned this value using the corrected helper query.

## 29. Required PHP extensions

All 13 required modules from the verifier and setup baseline were loaded: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer and xml. All nine feature modules checked by the verifier loaded as well.

## 30. CLI runtime settings and OPcache

CLI OpenSSL 3.0.22. Zend OPcache was absent from loaded modules and both enable queries returned false. Memory 512M, execution time 0, upload/post 40M each, max uploads 20, timezone Europe/Berlin, display and log errors enabled, error_reporting 22527.

## 31. Composer verification

The Composer wrapper uses `C:\ProgramData\ComposerSetup\bin\composer.phar` under the approved PHP 8.4.27. Composer 2.10.3 returned 0 on version and 1 on a harmless nonexistent command with plugins/scripts disabled. The wrapper itself remained unchanged.

## 32. Node.js verification

`C:\Program Files\nodejs\node.exe` reported v24.15.0 and x64 via process metadata.

## 33. npm verification

Both `npm.ps1` and `npm.cmd` resolved under `C:\Program Files\nodejs`. Explicit `npm.cmd --version` and the Core verifier reported 11.12.1.

## 34. Git verification

`C:\Program Files\Git\cmd\git.exe` reported 2.52.0.windows.1.

## 35. Toolchain version comparison

Measured CLI/tool versions match ENV-01. Installed Apache and MariaDB client values also match historical versions. Live services remain unmeasured.

## 36. Apache process discovery

`Get-Process` returned no visible httpd process. CIM inspection was denied. No PID, parent PID, start time or live invocation arguments could be confirmed.

## 37. Apache executable provenance

The XAMPP2 binary is `C:\newserver\xampp2\apache\bin\httpd.exe` on disk. This is insufficient to identify a live process.

## 38. Apache configuration provenance

On-disk XAMPP2 config specifies the htdocs document root, port 80, includes XAMPP PHP and SSL configuration, and configures the PHP handler for `.php`. SSL config declares 443; AJP routes `/examples`. Mapping these files to an active process and the intended local host route remains unverified.

## 39. Apache version and OpenSSL observations

Explicit `httpd.exe -V` returned 2.4.65 Win64, Apache Lounge VS17, WinNT MPM, build 24 July 2025, exit 0. The installed libssl-3-x64.dll file version is 3.5.1. Live Apache version/OpenSSL provenance remains unverified.

## 40. Apache listening endpoints

The inspected config declares 80 and 443. netstat displayed no visible TCP rows, and direct loopback TCP attempts returned a socket access permission error. Actual endpoints and process ownership remain unavailable.

## 41. Web diagnostic safety preconditions

Identified the on-disk root and PHP handler. Live endpoint, listener owner and effective routing or loopback-only access could not be established. The safety gate was held before any write.

## 42. Web diagnostic implementation and execution

No diagnostic was implemented, staged, or requested over HTTP. No token or endpoint was generated. Resume only after confirming runtime ownership and effective loopback-only routing under the owner's existing authorization.

## 43. Actual web PHP runtime

Current web PHP version, SAPI, binary, INI, ext, modules, OpenSSL and OPcache remain BLOCKED.

## 44. CLI and web runtime comparison

Current CLI observations are in §§24–30. A CLI/web comparison awaits actual web PHP results.

## 45. Web diagnostic cleanup

No diagnostic existed to remove. Final inventory had only the authorized persistent report addition.

## 46. MariaDB process discovery

No MariaDB or mysqld process was visible through Get-Process. CIM process inspection was denied.

## 47. MariaDB executable provenance

`mysql.exe --version` in the approved installation returned client version 10.11.16-MariaDB. This does not identify the running server or its process path.

## 48. Database listening endpoints

`my.ini` lists 3306. The local TCP check was denied and no listener ownership was established.

## 49. Authentication method and limitations

Only an existing authorized authentication mechanism is allowed. No owner credential/session was available in the execution context. No speculative credentials were used. The owner can provide read-only results from an existing authenticated phpMyAdmin session.

## 50. Authenticated server identity

No actual authenticated server identity was obtained.

| Observation | Actual | Scope | Query | Authentication provenance | Status | Interpretation | Limitation |
|---|---|---|---|---|---|---|---|
| Server version, comment, hostname and port | Unavailable | Server | `SELECT VERSION(), @@version_comment, @@hostname, @@port` | No authenticated connection | BLOCKED | Live server identity | Owner result pending |
| Base and data directories | Unavailable | Server | `SELECT @@basedir, @@datadir` | No authenticated connection | BLOCKED | XAMPP2 provenance | Owner result pending |
| Server character set and collation | Unavailable | Server | `SELECT @@character_set_server, @@collation_server` | No authenticated connection | BLOCKED | Defaults only | Owner result pending |
| Database charset, collation and current database | Unavailable | Session | `SELECT @@character_set_database, @@collation_database, DATABASE()` | No authenticated connection | BLOCKED | Selection and session context | Owner result pending |
| Default storage engine | Unavailable | Effective session | `SELECT @@default_storage_engine` | No authenticated connection | BLOCKED | Effective engine default | Owner result pending |
| InnoDB support and transaction/foreign-key capability | Unavailable | Server | `SHOW ENGINES` | No authenticated connection | BLOCKED | Advertised support | Owner result pending |
| SQL mode | Unavailable | Global/session | `SHOW GLOBAL VARIABLES; SELECT @@SESSION.sql_mode` | No authenticated connection | BLOCKED | Distinguish policies by scope | Owner result pending |
| innodb_file_per_table, max_allowed_packet, lower_case_table_names | Unavailable | Global | `SHOW GLOBAL VARIABLES filtered in §64` | No authenticated connection | BLOCKED | Server runtime variables | Owner result pending |
| Server/session timezone and system timezone | Unavailable | Global/session | `SHOW GLOBAL/SESSION VARIABLES; SELECT @@SESSION.time_zone` | No authenticated connection | BLOCKED | Separate time scopes | Owner result pending |
| Transaction isolation and its MariaDB alias | Unavailable | Global/session | `SHOW GLOBAL/SESSION VARIABLES for transaction_isolation and tx_isolation` | No authenticated connection | BLOCKED | Server-dependent variable names | Owner result pending |
| InnoDB strict mode, maximum connections and wait timeout | Unavailable | Global | `SHOW GLOBAL VARIABLES filtered in §64` | No authenticated connection | BLOCKED | Record if returned | Owner result pending |
| psd_db and psd_test_db exact visibility | Unavailable | Authenticated account | `Exact SCHEMATA query in §64` | No authenticated connection | BLOCKED | Zero rows establish account visibility only | Owner result pending |

## 51. Database character set and collation

Server and current-database character set and collation are blocked. The supplied owner query reports `DATABASE()` to establish selection context.

## 52. Storage engine and InnoDB observations

Default storage engine and InnoDB capability are blocked. The approved handoff uses SELECT and SHOW ENGINES without creating a table.

## 53. SQL mode and runtime variables

Global and session SQL modes, runtime variables, timezone and isolation were not retrieved. §64 includes global/session queries and both supported isolation variable-name candidates.

## 54. Database existence and visibility checks

Neither `psd_db` nor `psd_test_db` has current visibility evidence. §64 uses exact binary comparison. Missing rows would establish account visibility only.

## 55. Database read-only compliance

Zero database connections authenticated, zero queries executed and zero write operations. No passwords were requested or displayed. MariaDB client evidence was not substituted for server or MySQL evidence.

## 56. ENV-RF01 investigation and disposition

**ENV-RF01 · Medium · RESOLVED — CORRECTED AND VERIFIED.** Native Desktop 5.1 direct query exited 255 with undefined constant; its original verifier helper rejected the attempted query. Core succeeded. The replacement PHP inner single-quoted string returned the approved path and exit 0 through the helper in both shells. The actual integrated-terminal verifier and Desktop script-file launch remain separate missing evidence. PRE01-T73–78.

## 57. ENV-RF02 investigation and disposition

**ENV-RF02 · Medium · RESOLVED — CORRECTED AND VERIFIED.** A real query emitted valid names before exit 7; the old membership expression still recognized ctype. The result gate now requires launch, exit 0, no captured errors and well-formed nonempty line output before any membership checks. The actual required loop counted missing curl as a failure. PRE01-T79–89.

## 58. ENV-RF03 investigation and disposition

**ENV-RF03 · Low · RESOLVED — CORRECTED AND VERIFIED.** Original activated run warned for XAMPP2. The final code checks actual command type/path, target-first PATH context and approved runtime version/binary. Verified PASS for activated XAMPP2, INFO for unactivated XAMPP1, WARNING for an unexpected external default, FAIL for shadowing or activated wrong path and BLOCKED when unavailable. PRE01-T90–97.

## 59. Authorized verifier change diff

Only `scripts/verify-environment.ps1` changed technically. Diff groups are the portable PHP expression, a gate before existing extension membership loops, and default resolution classification and corresponding counters. The existing loaded INI and extension-directory path validations and service checks were preserved. No dependency or persistent artifact was introduced.

## 60. Original and final verifier execution

| Run | Exit | Failures | Warnings | Unverified | Blocked | Key difference |
|---|---:|---:|---:|---:|---:|---|
| Original activated Core | 2 | 0 | 1 | 3 | 0 | Wrong default PHP warning for correct XAMPP2 |
| Final activated Core | 2 | 0 | 0 | 3 | 0 | Default PHP and both PHP paths PASS |

The three unverified results are Apache identity, MariaDB identity and live metadata. The attempted Desktop full-file run returned AuthorizationManager UnauthorizedAccess and exit 1 before verifier output. This is a shell execution limitation, separate from the measured verifier exit 2.

## 61. Verifier exit-code contract validation

Controlled copies of the unchanged exit decision in child processes returned 0 for clean, 1 for failure, and 2 separately for a warning, unverified observation, or blocked observation. Failure took precedence over a warning. This evidence is separate from service readiness.

## 62. Complete PRE-01 test register

| Test | Objective and expected evidence | Preconditions | Performed procedure | Actual result | Evidence | Status | Limitation | Cleanup |
|---|---|---|---|---|---|---|---|---|
| PRE01-T01 | Confirm actual workspace identity | Approved PSD Windows workspace | Inspect workspace and compare SHA-256 | Confirmed C:\newserver\xampp2\htdocs\psd. | §11 | PASS | — | None required |
| PRE01-T02 | Record initial inventory and hashes | Approved PSD Windows workspace | Inspect workspace and compare SHA-256 | Enumerated and SHA-256 hashed 147 initial files. | §12 | PASS | — | None required |
| PRE01-T03 | Verify backup integrity | Approved PSD Windows workspace | Inspect workspace and compare SHA-256 | Nine backup copies matched original SHA-256. | §14 | PASS | — | Recovery copy retained |
| PRE01-T04 | Record Windows runtime baseline | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Windows 25H2, build 26200.9711; OS and process x64. | §17 | PASS | — | None required |
| PRE01-T05 | Record actual Codex PowerShell environment | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | PowerShell Core 7.7.0, native mode Windows. | §18 | PASS | — | None required |
| PRE01-T06 | Record actual integrated-terminal environment | Actual owner VS Code session | Check availability of actual terminal evidence | Current actual VS Code integrated terminal unavailable in this execution context. | §19 | BLOCKED | Current integrated-terminal evidence missing | None required |
| PRE01-T07 | Record native argument-passing behavior | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Core 7.7.0 Windows mode and Desktop 5.1 legacy behavior distinguished using direct queries and helper calls. | §20 | PASS | — | None required |
| PRE01-T08 | Verify activated PHP command resolution | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Activated where.exe returned XAMPP2 first and XAMPP1 second. | §22 | PASS | — | Process-local PATH restored as applicable |
| PRE01-T09 | Verify repeated activation stability | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Second dot-source kept PATH identical. | §22 | PASS | — | Process-local PATH restored as applicable |
| PRE01-T10 | Verify unactivated comparison behavior where available | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Independent process initially resolved XAMPP1 PHP. | §22 | PASS | — | Process-local PATH restored as applicable |
| PRE01-T11 | Verify XAMPP1 command entry preservation | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | Activated where.exe retained XAMPP1 after XAMPP2. | §22 | PASS | — | Process-local PATH restored as applicable |
| PRE01-T12 | Verify persistent PATH protection | Approved PSD Windows workspace | Inspect PowerShell, PATH and exact command resolution | User and Machine PATH hashes remained byte-identical. | §70 | PASS | — | Process-local PATH restored as applicable |
| PRE01-T13 | Direct PHP executable identity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Approved executable exists and actual PHP_BINARY matched the approved target. | §24 | PASS | — | None required |
| PRE01-T14 | Direct PHP version and build | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | PHP 8.4.27 CLI, ZTS x64 Visual C++ 2022, Zend Engine 4.4.27. | §25 | PASS | — | None required |
| PRE01-T15 | PHP wrapper executable selection | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Wrapper PHP_BINARY matched XAMPP2 and exit was 0. | §26 | PASS | — | None required |
| PRE01-T16 | PHP wrapper successful argument forwarding | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Wrapper forwarded -r argument and printed 42. | §26 | PASS | — | None required |
| PRE01-T17 | PHP wrapper nonzero exit propagation | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Wrapper forwarded exit(7) and reported exit 7. | §26 | PASS | — | None required |
| PRE01-T18 | Activated PHP actual binary | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Activated unqualified php reported XAMPP2 PHP_BINARY. | §26 | PASS | — | None required |
| PRE01-T19 | Actual loaded INI | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | php_ini_loaded_file() returned the approved XAMPP2 php.ini, existing leaf. | §27 | PASS | — | None required |
| PRE01-T20 | Actual extension directory | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | ini_get('extension_dir') returned the approved existing ext folder. | §28 | PASS | — | None required |
| PRE01-T21 | Required extension availability | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | All 13 required extension names in source and environment documentation were loaded. | §29 | PASS | — | None required |
| PRE01-T22 | Extension query command validity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Direct extension list succeeded and final verifier consumed valid output only. | §29 | PASS | — | None required |
| PRE01-T23 | Relevant CLI runtime settings | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Measured memory 512M, execution 0, upload/post 40M, max files 20, display/log on and error_reporting 22527. | §30 | PASS | — | None required |
| PRE01-T24 | CLI OPcache observation | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Zend OPcache absent from loaded modules; enable and CLI-enable queries returned false. | §30 | PASS | — | None required |
| PRE01-T25 | Composer executable or launcher identity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Get-Command selected ComposerSetup composer.bat; wrapper invokes matching explicit composer.phar. | §31 | PASS | — | None required |
| PRE01-T26 | Composer exact version | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Composer 2.10.3 version command exited 0. | §31 | PASS | — | None required |
| PRE01-T27 | Composer wrapper PHP association | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Version output identified XAMPP2 PHP 8.4.27. | §31 | PASS | — | None required |
| PRE01-T28 | Composer wrapper exit-status behavior | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Wrapper returned 0 for --version and 1 for a harmless nonexistent command. | §31 | PASS | — | None required |
| PRE01-T29 | Node.js executable identity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Get-Command selected C:\Program Files\nodejs\node.exe, confirmed by process.execPath. | §32 | PASS | — | None required |
| PRE01-T30 | Node.js version and architecture | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Node v24.15.0, x64. | §32 | PASS | — | None required |
| PRE01-T31 | npm launcher identity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Get-Command listed npm.ps1 and npm.cmd under C:\Program Files\nodejs. | §33 | PASS | — | None required |
| PRE01-T32 | npm version | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | npm.cmd reported 11.12.1. | §33 | PASS | — | None required |
| PRE01-T33 | Git executable identity | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Git selected C:\Program Files\Git\cmd\git.exe. | §34 | PASS | — | None required |
| PRE01-T34 | Git version | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Git reported 2.52.0.windows.1. | §34 | PASS | — | None required |
| PRE01-T35 | Historical version comparison | Approved PSD Windows workspace | Run explicit tool, wrapper or approved PHP metadata command | Composer, Node, npm and Git matched historical ENV-01 versions. | §35 | PASS | — | None required |
| PRE01-T36 | Discover live Apache process | Live service provenance and safe local routing | Get-Process and CIM | Get-Process returned no Apache in the visible context; CIM access denied. | §36 | UNVERIFIED | Live evidence not available in this shell | None required |
| PRE01-T37 | Establish Apache executable provenance | Live service provenance and safe local routing | Inspect PID/executable mapping | No authenticated PID/executable mapping available for Apache. | §37 | BLOCKED | Live evidence not available in this shell | None required |
| PRE01-T38 | Establish relevant configuration provenance | Live service provenance and safe local routing | Inspect root, handler and includes | On-disk configuration found; live association with runtime routing remains unverified. | §38 | UNVERIFIED | Live evidence not available in this shell | None required |
| PRE01-T39 | Verify Apache version and build | Live service provenance and safe local routing | Run approved httpd -V | Explicit XAMPP2 httpd -V reported 2.4.65 Win64, VS17, WinNT MPM, exit 0. | §39 | PASS | — | None required |
| PRE01-T40 | Verify listening endpoint ownership | Live service provenance and safe local routing | Compare configured ports with netstat and bounded TCP | Netstat showed no visible endpoint rows; loopback access denied, so PID ownership unavailable. | §40 | UNVERIFIED | Live evidence not available in this shell | None required |
| PRE01-T41 | Establish diagnostic safety preconditions | Live service provenance and safe local routing | Evaluate creation preconditions | Identified on-disk root and PHP handler; could not establish a reachable local service or effective loopback-only routing. | §41 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T42 | Verify diagnostic loopback access restriction | Live service provenance and safe local routing | Stopped before diagnostic creation | No endpoint was created or locally challenged because the safety preconditions failed. | §42 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T43 | Verify actual web PHP version | Live service provenance and safe local routing | No HTTP request | No Apache-served PHP response collected. | §43 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T44 | Verify actual web PHP SAPI | Live service provenance and safe local routing | No HTTP request | No Apache-served PHP response collected. | §43 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T45 | Verify actual web PHP loaded INI | Live service provenance and safe local routing | No HTTP request | No Apache-served PHP response collected. | §43 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T46 | Verify actual web PHP extension directory | Live service provenance and safe local routing | No HTTP request | No Apache-served PHP response collected. | §43 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T47 | Verify required web PHP extensions | Live service provenance and safe local routing | No HTTP request | No Apache-served PHP response collected. | §43 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T48 | Compare CLI and web runtime observations | Live service provenance and safe local routing | Compare available CLI and web evidence | CLI verified; web runtime unavailable for comparison. | §44 | BLOCKED | Live evidence not available in this shell | No diagnostic created |
| PRE01-T49 | Verify diagnostic file removal | Live service provenance and safe local routing | Compare workspace inventories | No diagnostic file was created, so removal was unnecessary. | §45 | NOT APPLICABLE | No diagnostic created | No diagnostic created |
| PRE01-T50 | Verify diagnostic metadata no longer available | Live service provenance and safe local routing | Inspect artifact register | No diagnostic metadata was exposed by this task; no diagnostic URL existed to retest. | §45 | NOT APPLICABLE | No diagnostic created | No diagnostic created |
| PRE01-T51 | Discover live database server process | Live process or authorized authentication, as applicable | Get-Process and CIM | Get-Process returned no visible MariaDB process; CIM access denied. | §46 | UNVERIFIED | Live evidence not available in this shell | None required |
| PRE01-T52 | Establish database executable provenance | Live process or authorized authentication, as applicable | Inspect process/path evidence | No live process executable path available. | §47 | BLOCKED | Live evidence not available in this shell | None required |
| PRE01-T53 | Verify database listening endpoint | Live process or authorized authentication, as applicable | Check config, netstat and bounded loopback | On-disk port is 3306; actual listener/PID inaccessible and TCP denied. | §48 | UNVERIFIED | Live evidence not available in this shell | None required |
| PRE01-T54 | Establish authorized authenticated connection | Live process or authorized authentication, as applicable | Check authorized connection availability | No available authenticated connection. Existing owner phpMyAdmin method awaits evidence. | §49 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T55 | Verify actual server version | Live process or authorized authentication, as applicable | Await approved session metadata | Only client version 10.11.16 measured; live server version unavailable. | §50 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T56 | Verify server base directory | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated result for @@basedir. | §50 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T57 | Verify server data directory | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated result for @@datadir. | §50 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T58 | Verify server character set | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated result for @@character_set_server. | §51 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T59 | Verify server collation | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated result for @@collation_server. | §51 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T60 | Verify default storage engine | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated result for @@default_storage_engine. | §52 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T61 | Verify InnoDB availability | Live process or authorized authentication, as applicable | Await approved session metadata | SHOW ENGINES unavailable without an authenticated session. | §52 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T62 | Verify global SQL mode | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated global sql_mode. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T63 | Verify session SQL mode | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated session sql_mode. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T64 | Verify innodb_file_per_table | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated innodb_file_per_table. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T65 | Verify max_allowed_packet | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated max_allowed_packet. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T66 | Verify lower_case_table_names | Live process or authorized authentication, as applicable | Await approved session metadata | No authenticated lower_case_table_names. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T67 | Verify relevant timezone metadata | Live process or authorized authentication, as applicable | Await approved session metadata | Global, system and session time zone unavailable. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T68 | Verify relevant transaction isolation metadata | Live process or authorized authentication, as applicable | Await approved session metadata | Transaction isolation unavailable. | §53 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T69 | Verify exact psd_db visibility | Live process or authorized authentication, as applicable | Await approved session metadata | Exact psd_db metadata visibility untested. | §54 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T70 | Verify exact psd_test_db visibility | Live process or authorized authentication, as applicable | Await approved session metadata | Exact psd_test_db metadata visibility untested. | §54 | BLOCKED | No authorized authenticated session available | None required |
| PRE01-T71 | Verify metadata visibility limitations documented | Live process or authorized authentication, as applicable | Document account-scoped visibility | No connection attempt with guessed credentials; absence cannot be inferred from account visibility. | §54 | PASS | — | None required |
| PRE01-T72 | Verify read-only database operation compliance | Live process or authorized authentication, as applicable | Review performed operations | Zero SQL or database write operations performed. | §55 | PASS | — | None required |
| PRE01-T73 | Inspect current native argument construction | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Inspected original query and exact Invoke-Captured array invocation. | §56 | PASS | — | No fixture file |
| PRE01-T74 | Reproduce original direct-command behavior | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Original direct query succeeded in Core 7.7.0 and failed with exit 255 in Desktop 5.1. | §56 | PASS | — | No fixture file |
| PRE01-T75 | Test current invocation-helper behavior | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Original helper returned the expected ext path in Core and rejected the original argument in Desktop. | §56 | PASS | — | No fixture file |
| PRE01-T76 | Test candidate safe query behavior | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Corrected exact helper query returned the approved ext path with exit 0 in both shells. | §56 | PASS | — | No fixture file |
| PRE01-T77 | Verify actual integrated-terminal compatibility | Actual owner VS Code session | Check availability of actual terminal evidence | Current actual VS Code integrated-terminal evidence still required. | §56 | BLOCKED | Current integrated-terminal evidence missing | No fixture file |
| PRE01-T78 | Verify final query exit-status handling | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Corrected expression emitting expected path then exit 7 produced FAIL. | §56 | PASS | — | No fixture file |
| PRE01-T79 | Inspect captured-result validation | Approved PSD Windows workspace | Compare direct and invocation-helper observations | Baseline membership accepted ctype text despite a real native exit 7; final result guard inspected. | §57 | PASS | — | No fixture file |
| PRE01-T80 | Native executable unavailable | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Nonexistent native executable rejected by real capture helper. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T81 | Command launch failure | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Controlled Launched=false evidence suppressed all membership output. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T82 | Nonzero exit status | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP exit 7 without stdout rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T83 | Nonzero exit with valid-looking extension output | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP valid extension list followed by exit 7 rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T84 | Partial output followed by failure | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP partial ctype output followed by exit 7 rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T85 | Error output with valid-looking output | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP stdout plus stderr rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T86 | Empty output | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP successful empty output rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T87 | Malformed output | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Malformed punctuation and blank internal line cases rejected. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T88 | Missing required extension | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Executed actual required-membership loop against controlled ctype-only input; curl FAIL counted once. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T89 | Successful valid extension output | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real PHP output admitted names and agreed with installed module list. | §57 | PASS | Controlled where indicated | No fixture file |
| PRE01-T90 | Inspect existing default PHP status logic | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Original activated run visibly emitted a warning for correct XAMPP2. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T91 | Correct activated XAMPP2 selection | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real activated context returned PASS for executable, version and binary. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T92 | Intentional unactivated XAMPP1 selection | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Independent unactivated XAMPP1 resolved to INFO. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T93 | Unexpected PHP executable | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Controlled unrelated executable outside activation yielded WARNING. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T94 | PHP alias or function shadowing | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Real function shadowing yielded FAIL. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T95 | Incorrect PHP in activated context | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Controlled XAMPP1 while approved directory was first yielded FAIL. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T96 | PHP command unavailable | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Controlled missing command yielded BLOCKED. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T97 | Warning and failure counter consistency | Isolated read-only command or controlled input | Run capture helper, controlled evidence or extracted membership/status branch | Actual switch excerpt produced exact expected counter deltas for all five states. | §58 | PASS | Controlled where indicated | No fixture file |
| PRE01-T98 | PowerShell syntax validation | Approved PSD Windows workspace | Parse verifier or run approved verifier file | PowerShell parser returned zero errors for verifier. | §59 | PASS | — | No fixture file |
| PRE01-T99 | Actual verifier execution before correction | Approved PSD Windows workspace | Parse verifier or run approved verifier file | Original activated run exit 2, 0 failures, 1 warning, 3 unverified, 0 blocked. | §60 | PASS | — | No fixture file |
| PRE01-T100 | Actual verifier execution after final disposition | Approved PSD Windows workspace | Parse verifier or run approved verifier file | Final activated Core run exit 2, 0 failures, 0 warnings, 3 unverified, 0 blocked. | §60 | PASS | — | No fixture file |
| PRE01-T101 | Exit 0 contract using controlled evidence | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision in controlled child with all counters zero returned 0. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T102 | Exit 1 contract using controlled failure | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision with failures=1 returned 1. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T103 | Exit 2 contract using controlled warning | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision with warnings=1 returned 2. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T104 | Exit 2 contract using controlled unverified result | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision with unverified=1 returned 2. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T105 | Exit 2 contract using controlled blocked result | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision with blocked=1 returned 2. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T106 | Failure precedence over warning | Controlled test evidence and approved CLI | Execute unchanged exit decision in isolated Core child | Exact exit decision with failures=1 and warnings=1 returned 1. | §61 | PASS | Controlled where indicated | No fixture file |
| PRE01-T107 | Loaded INI false-PASS prevention preserved | Controlled test evidence and approved CLI | Run negative path or exact-binary regression | Real PHP -n returned no loaded INI and validator rejected it. | §59 | PASS | — | No fixture file |
| PRE01-T108 | Extension-directory false-PASS prevention preserved | Controlled test evidence and approved CLI | Run negative path or exact-binary regression | Actual unrelated PHP_BINDIR value rejected as extension directory. | §59 | PASS | — | No fixture file |
| PRE01-T109 | Approved PHP path verification preserved | Controlled test evidence and approved CLI | Run negative path or exact-binary regression | Activated Get-Command and PHP_BINARY both matched approved executable. | §59 | PASS | — | No fixture file |
| PRE01-T110 | Actual verifier integrated-terminal execution | Actual owner VS Code session | Check availability of actual terminal evidence | No current actual integrated-terminal verifier run; Desktop full-file launch denied in available shell. | §64 | BLOCKED | Current integrated-terminal evidence missing | None required |
| PRE01-T111 | Authorized verifier change boundary | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Source comparison confined to authorized verifier and three registered findings. | §67 | PASS | — | None required |
| PRE01-T112 | Four protected technical files unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | All four explicitly protected technical files have matching hashes. | §67 | PASS | — | None required |
| PRE01-T113 | Protected documentation unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | All protected project documentation hash comparisons matched. | §67 | PASS | — | None required |
| PRE01-T114 | Selected XAMPP1 files unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | All nine selected XAMPP1 file hashes matched. | §69 | PASS | — | None required |
| PRE01-T115 | Selected XAMPP2 configuration and binary files unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | All nine selected XAMPP2 file hashes matched. | §69 | PASS | — | None required |
| PRE01-T116 | Persistent User PATH unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Persistent User PATH SHA-256 matched baseline. | §70 | PASS | — | None required |
| PRE01-T117 | Persistent Machine PATH unchanged | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Persistent Machine PATH SHA-256 matched baseline. | §70 | PASS | — | None required |
| PRE01-T118 | Temporary fixture cleanup | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Fixtures ran in memory or child command text; no temporary project files remained. | §66 | PASS | — | None required |
| PRE01-T119 | Temporary diagnostic cleanup | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Web diagnostic not created, so cleanup unnecessary. | §66 | NOT APPLICABLE | No diagnostic created | No diagnostic created |
| PRE01-T120 | Final workspace inventory | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | 147 initial and 148 final files; nine scope-limited modifications and one report. | §71 | PASS | — | None required |
| PRE01-T121 | No unauthorized file additions | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Only the authorized new report was added. | §71 | PASS | — | None required |
| PRE01-T122 | No unauthorized file modifications | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | All changes confined to one verifier and eight authorized documents. | §71 | PASS | — | None required |
| PRE01-T123 | No existing file deletion | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | No original inventory entry was deleted. | §71 | PASS | — | None required |
| PRE01-T124 | No database modification | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | Zero SQL/database write operations performed. | §55 | PASS | — | None required |
| PRE01-T125 | No subsequent task execution | Baseline inventory and rollback verification | Compare hashes, inventory or operation scope | No PRE-02, PRE-03 or PSD-010 execution. | §74 | PASS | — | None required |

## 63. Complete PRE-01 acceptance criterion register

| Criterion | Requirement | Status | Specific evidence | Related test and section | Method | Limitation |
|---|---|---|---|---|---|---|
| PRE01-AC-001 | Actual authorized workspace confirmed. | PASS | Authorized root confirmed by Get-Location. | §11 | Documentation or workspace comparison | — |
| PRE01-AC-002 | AGENTS.md reviewed. | PASS | AGENTS.md read before execution. | §8 | Documentation or workspace comparison | — |
| PRE01-AC-003 | Owner authorization recorded. | PASS | Explicit authorization and its limits recorded. | §3 | Documentation or workspace comparison | — |
| PRE01-AC-004 | ENV-01-R1 acceptance recorded. | PASS | Owner accepted and closed ENV-01-R1. | §10 | Documentation or workspace comparison | — |
| PRE01-AC-005 | Historical ENV-01 results preserved. | PASS | Original ENV-01 report matches initial SHA-256. | §9 | Documentation or workspace comparison | — |
| PRE01-AC-006 | Historical ENV-01-R1 results preserved. | PASS | ENV-01-R1 report matches initial SHA-256. | §10 | Documentation or workspace comparison | — |
| PRE01-AC-007 | Existing technical files reviewed. | PASS | Activation, verifier, two wrappers and VS Code settings reviewed. | §8 | Documentation or workspace comparison | — |
| PRE01-AC-008 | Authorized modification scope established. | PASS | Only verifier eligible for three defects. | §4 | Documentation or workspace comparison | — |
| PRE01-AC-009 | Protected file scope established. | PASS | Protected project and selected external scope defined. | §6 | Documentation or workspace comparison | — |
| PRE01-AC-010 | Initial workspace inventory recorded. | PASS | Enumerated and SHA-256 hashed 147 initial files. | PRE01-T02 · §12 | Documentation or workspace comparison | — |
| PRE01-AC-011 | Initial file hashes recorded. | PASS | Enumerated and SHA-256 hashed 147 initial files. | PRE01-T02 · §12 | Documentation or workspace comparison | — |
| PRE01-AC-012 | Backup location outside web roots established. | PASS | Nine backup copies matched original SHA-256. | PRE01-T03 · §14 | Documentation or workspace comparison | — |
| PRE01-AC-013 | Backup integrity verified. | PASS | Nine backup copies matched original SHA-256. | PRE01-T03 · §14 | Documentation or workspace comparison | — |
| PRE01-AC-014 | Temporary artifact register maintained. | PASS | Fixtures ran in memory or child command text; no temporary project files remained. | PRE01-T118 · §66 | Integrity or scope review | — |
| PRE01-AC-015 | Evidence provenance distinguished. | PASS | Current, controlled, historical and owner evidence are separately identified. | §16 | Documentation or workspace comparison | — |
| PRE01-AC-016 | Credential handling restrictions preserved. | PASS | No credentials guessed, collected or disclosed. | PRE01-T72 · §49 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-017 | Actual Windows version recorded. | PASS | Windows 25H2, build 26200.9711; OS and process x64. | PRE01-T04 · §17 | Documentation or workspace comparison | — |
| PRE01-AC-018 | Actual operating system architecture recorded. | PASS | Windows 25H2, build 26200.9711; OS and process x64. | PRE01-T04 · §17 | Documentation or workspace comparison | — |
| PRE01-AC-019 | Actual Codex PowerShell edition recorded. | PASS | PowerShell Core 7.7.0, native mode Windows. | PRE01-T05 · §18 | Documentation or workspace comparison | — |
| PRE01-AC-020 | Actual Codex PowerShell version recorded. | PASS | PowerShell Core 7.7.0, native mode Windows. | PRE01-T05 · §18 | Documentation or workspace comparison | — |
| PRE01-AC-021 | Actual integrated-terminal edition recorded. | BLOCKED | Current actual VS Code integrated terminal unavailable in this execution context. | PRE01-T06 · §19 | Documentation or workspace comparison | Mandatory current runtime evidence unavailable |
| PRE01-AC-022 | Actual integrated-terminal version recorded. | BLOCKED | Current actual VS Code integrated terminal unavailable in this execution context. | PRE01-T06 · §19 | Documentation or workspace comparison | Mandatory current runtime evidence unavailable |
| PRE01-AC-023 | Native argument-passing behavior established where applicable. | PASS | Core 7.7.0 Windows mode and Desktop 5.1 legacy behavior distinguished using direct queries and helper calls. | PRE01-T07 · §20 | Documentation or workspace comparison | — |
| PRE01-AC-024 | Shell contexts distinguished. | PASS | Core 7.7.0 Windows mode and Desktop 5.1 legacy behavior distinguished using direct queries and helper calls. | PRE01-T07 · §20 | Documentation or workspace comparison | — |
| PRE01-AC-025 | Actual PHP command resolution inspected. | PASS | Activated where.exe returned XAMPP2 first and XAMPP1 second. | PRE01-T08 · §22 | Documentation or workspace comparison | — |
| PRE01-AC-026 | Approved activated PHP precedence verified. | PASS | Activated where.exe returned XAMPP2 first and XAMPP1 second. | PRE01-T08 · §22 | Documentation or workspace comparison | — |
| PRE01-AC-027 | Repeated activation stability verified. | PASS | Second dot-source kept PATH identical. | PRE01-T09 · §22 | Documentation or workspace comparison | — |
| PRE01-AC-028 | XAMPP1 command entry preservation verified. | PASS | Activated where.exe retained XAMPP1 after XAMPP2. | PRE01-T11 · §22 | Documentation or workspace comparison | — |
| PRE01-AC-029 | Unactivated comparison behavior verified or explicitly limited. | PASS | Independent process initially resolved XAMPP1 PHP. | PRE01-T10 · §22 | Documentation or workspace comparison | — |
| PRE01-AC-030 | No persistent PATH modification performed. | PASS | User and Machine PATH hashes remained byte-identical. | PRE01-T12 · §70 | Documentation or workspace comparison | — |
| PRE01-AC-031 | Approved PHP executable exists. | PASS | Approved executable exists and actual PHP_BINARY matched the approved target. | PRE01-T13 · §24 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-032 | Actual PHP executable identity established. | PASS | Approved executable exists and actual PHP_BINARY matched the approved target. | PRE01-T13 · §24 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-033 | Actual PHP version established. | PASS | PHP 8.4.27 CLI, ZTS x64 Visual C++ 2022, Zend Engine 4.4.27. | PRE01-T14 · §25 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-034 | Actual PHP architecture established. | PASS | PHP 8.4.27 CLI, ZTS x64 Visual C++ 2022, Zend Engine 4.4.27. | PRE01-T14 · §25 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-035 | Actual PHP build information recorded. | PASS | PHP 8.4.27 CLI, ZTS x64 Visual C++ 2022, Zend Engine 4.4.27. | PRE01-T14 · §25 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-036 | Actual CLI SAPI established. | PASS | PHP 8.4.27 CLI, ZTS x64 Visual C++ 2022, Zend Engine 4.4.27. | PRE01-T14 · §25 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-037 | PHP wrapper executable selection verified. | PASS | Wrapper PHP_BINARY matched XAMPP2 and exit was 0. | PRE01-T15 · §26 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-038 | PHP wrapper argument forwarding verified. | PASS | Wrapper forwarded -r argument and printed 42. | PRE01-T16 · §26 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-039 | PHP wrapper exit propagation verified. | PASS | Wrapper forwarded exit(7) and reported exit 7. | PRE01-T17 · §26 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-040 | Actual loaded INI established. | PASS | php_ini_loaded_file() returned the approved XAMPP2 php.ini, existing leaf. | PRE01-T19 · §27 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-041 | Loaded INI file existence verified. | PASS | Test-Path verified the loaded INI exists as a leaf. | PRE01-T19 · §27 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-042 | Loaded INI target consistency verified. | PASS | Normalized observed INI matched the approved XAMPP2 INI. | PRE01-T19 · §27 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-043 | Actual extension directory established. | PASS | ini_get('extension_dir') returned the approved existing ext folder. | PRE01-T20 · §28 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-044 | Extension directory existence verified. | PASS | Test-Path verified the reported ext path is a directory. | PRE01-T20 · §28 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-045 | Extension directory target consistency verified. | PASS | Reported ext matched the approved XAMPP2 directory. | PRE01-T20 · §28 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-046 | Required extension list grounded in existing documentation. | PASS | The required set of 13 names was reconciled against project documentation and source. | PRE01-T21 · §29 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-047 | Required extension availability verified. | PASS | All 13 required extension names in source and environment documentation were loaded. | PRE01-T21 · §29 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-048 | Extension query command success validated. | PASS | Direct extension list succeeded and final verifier consumed valid output only. | PRE01-T22 · §29 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-049 | CLI OPcache status recorded. | PASS | Zend OPcache absent from loaded modules; enable and CLI-enable queries returned false. | PRE01-T24 · §30 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-050 | Relevant CLI runtime settings recorded. | PASS | Measured memory 512M, execution 0, upload/post 40M, max files 20, display/log on and error_reporting 22527. | PRE01-T23 · §30 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-051 | Composer launcher identity established. | PASS | Get-Command selected ComposerSetup composer.bat; wrapper invokes matching explicit composer.phar. | PRE01-T25 · §31 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-052 | Composer version established. | PASS | Composer 2.10.3 version command exited 0. | PRE01-T26 · §31 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-053 | Composer wrapper PHP association established. | PASS | Version output identified XAMPP2 PHP 8.4.27. | PRE01-T27 · §31 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-054 | Composer wrapper behavior verified. | PASS | Wrapper returned 0 for --version and 1 for a harmless nonexistent command. | PRE01-T28 · §31 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-055 | Node.js executable established. | PASS | Get-Command selected C:\Program Files\nodejs\node.exe, confirmed by process.execPath. | PRE01-T29 · §32 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-056 | Node.js version established. | PASS | Node v24.15.0, x64. | PRE01-T30 · §32 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-057 | Node.js architecture recorded. | PASS | Node v24.15.0, x64. | PRE01-T30 · §32 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-058 | npm launcher established. | PASS | Get-Command listed npm.ps1 and npm.cmd under C:\Program Files\nodejs. | PRE01-T31 · §33 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-059 | npm version established. | PASS | npm.cmd reported 11.12.1. | PRE01-T32 · §33 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-060 | Git executable established. | PASS | Git selected C:\Program Files\Git\cmd\git.exe. | PRE01-T33 · §34 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-061 | Git version established. | PASS | Git reported 2.52.0.windows.1. | PRE01-T34 · §34 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-062 | Historical toolchain comparison completed. | PASS | Composer, Node, npm and Git matched historical ENV-01 versions. | PRE01-T35 · §35 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-063 | Version drift accurately classified. | PASS | Composer, Node, npm and Git matched historical ENV-01 versions. | PRE01-T35 · §35 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-064 | No package installation performed. | PASS | No PRE-02, PRE-03 or PSD-010 execution. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-065 | Live Apache process identified. | BLOCKED | Get-Process returned no Apache in the visible context; CIM access denied. | PRE01-T36 · §36 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-066 | Actual Apache process ID recorded. | BLOCKED | Get-Process returned no Apache in the visible context; CIM access denied. | PRE01-T36 · §36 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-067 | Actual Apache executable provenance established. | BLOCKED | No authenticated PID/executable mapping available for Apache. | PRE01-T37 · §37 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-068 | Apache configuration provenance established to required extent. | PARTIAL | On-disk configuration found; live association with runtime routing remains unverified. | PRE01-T38 · §38 | Runtime, controlled test or documented inspection | Live association or owner authentication evidence pending |
| PRE01-AC-069 | Apache version established. | PARTIAL | Installed Apache binary is 2.4.65; live Apache version unavailable. | PRE01-T39 · §39 | Runtime, controlled test or documented inspection | Live association or owner authentication evidence pending |
| PRE01-AC-070 | Apache OpenSSL information recorded where available. | PARTIAL | The installed OpenSSL DLL file version is 3.5.1; live linkage remains unverified. | PRE01-T39 · §39 | Runtime, controlled test or documented inspection | Live association or owner authentication evidence pending |
| PRE01-AC-071 | Listening endpoint ownership established. | BLOCKED | Netstat showed no visible endpoint rows; loopback access denied, so PID ownership unavailable. | PRE01-T40 · §40 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-072 | Intended local HTTP endpoint established. | BLOCKED | Netstat showed no visible endpoint rows; loopback access denied, so PID ownership unavailable. | PRE01-T40 · §40 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-073 | Diagnostic safety preconditions evaluated. | PASS | On-disk root and PHP handler found. Inaccessible live routing blocked creation. | PRE01-T41 · §41 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-074 | Effective diagnostic loopback restriction established. | BLOCKED | No endpoint was created or locally challenged because the safety preconditions failed. | PRE01-T42 · §42 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-075 | Diagnostic metadata scope minimized. | NOT APPLICABLE | No diagnostic was created or exposed. The approved minimal scope remains the only permitted payload. | PRE01-T42 · §42 | Runtime, controlled test or documented inspection | No diagnostic created |
| PRE01-AC-076 | No sensitive diagnostic content introduced. | PASS | No diagnostic content, token or credentials were written or sent. | PRE01-T42 · §42 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-077 | Actual web PHP version established. | BLOCKED | No Apache-served PHP response collected. | PRE01-T43 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-078 | Actual web PHP SAPI established. | BLOCKED | No Apache-served PHP response collected. | PRE01-T44 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-079 | Actual web PHP loaded INI established. | BLOCKED | No Apache-served PHP response collected. | PRE01-T45 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-080 | Actual web PHP extension directory established. | BLOCKED | No Apache-served PHP response collected. | PRE01-T46 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-081 | Required web PHP extensions verified. | BLOCKED | No Apache-served PHP response collected. | PRE01-T47 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-082 | Web OPcache status recorded. | BLOCKED | No web PHP OPcache response was collected. | PRE01-T47 · §43 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-083 | CLI and web runtime comparison completed. | BLOCKED | CLI verified; web runtime unavailable for comparison. | PRE01-T48 · §44 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-084 | Diagnostic file removed. | NOT APPLICABLE | No diagnostic file was created, so removal was unnecessary. | PRE01-T49 · §45 | Runtime, controlled test or documented inspection | No diagnostic created |
| PRE01-AC-085 | Diagnostic metadata no longer available. | NOT APPLICABLE | No diagnostic metadata was exposed by this task; no diagnostic URL existed to retest. | PRE01-T50 · §45 | Runtime, controlled test or documented inspection | No diagnostic created |
| PRE01-AC-086 | Apache configuration unchanged. | PASS | Selected Apache config hashes matched initial values. | PRE01-T115 · §69 | Integrity or scope review | — |
| PRE01-AC-087 | Live database process identified. | BLOCKED | Get-Process returned no visible MariaDB process; CIM access denied. | PRE01-T51 · §46 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-088 | Actual database process ID recorded. | BLOCKED | Get-Process returned no visible MariaDB process; CIM access denied. | PRE01-T51 · §46 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-089 | Database executable provenance established. | BLOCKED | No live process executable path available. | PRE01-T52 · §47 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-090 | Database listening endpoint established. | BLOCKED | On-disk port is 3306; actual listener/PID inaccessible and TCP denied. | PRE01-T53 · §48 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-091 | Authorized authentication method established. | PARTIAL | Existing owner-authenticated phpMyAdmin is the allowed route; session output remains unavailable. | PRE01-T54 · §49 | Runtime, controlled test or documented inspection | Live association or owner authentication evidence pending |
| PRE01-AC-092 | Actual authenticated connection established. | BLOCKED | No available authenticated connection. Existing owner phpMyAdmin method awaits evidence. | PRE01-T54 · §49 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-093 | Actual server version established. | BLOCKED | Only client version 10.11.16 measured; live server version unavailable. | PRE01-T55 · §50 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-094 | Server base directory established. | BLOCKED | No authenticated result for @@basedir. | PRE01-T56 · §50 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-095 | Server data directory established. | BLOCKED | No authenticated result for @@datadir. | PRE01-T57 · §50 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-096 | Server character set established. | BLOCKED | No authenticated result for @@character_set_server. | PRE01-T58 · §51 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-097 | Server collation established. | BLOCKED | No authenticated result for @@collation_server. | PRE01-T59 · §51 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-098 | Default storage engine established. | BLOCKED | No authenticated result for @@default_storage_engine. | PRE01-T60 · §52 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-099 | InnoDB availability established. | BLOCKED | SHOW ENGINES unavailable without an authenticated session. | PRE01-T61 · §52 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-100 | Global SQL mode established. | BLOCKED | No authenticated global sql_mode. | PRE01-T62 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-101 | Session SQL mode established. | BLOCKED | No authenticated session sql_mode. | PRE01-T63 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-102 | innodb_file_per_table established. | BLOCKED | No authenticated innodb_file_per_table. | PRE01-T64 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-103 | max_allowed_packet established. | BLOCKED | No authenticated max_allowed_packet. | PRE01-T65 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-104 | lower_case_table_names established. | BLOCKED | No authenticated lower_case_table_names. | PRE01-T66 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-105 | Relevant timezone metadata established. | BLOCKED | Global, system and session time zone unavailable. | PRE01-T67 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-106 | Relevant transaction isolation metadata established. | BLOCKED | Transaction isolation unavailable. | PRE01-T68 · §53 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-107 | Exact psd_db visibility checked. | BLOCKED | Exact psd_db metadata visibility untested. | PRE01-T69 · §54 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-108 | Exact psd_test_db visibility checked. | BLOCKED | Exact psd_test_db metadata visibility untested. | PRE01-T70 · §54 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-109 | Metadata visibility limitations recorded. | PASS | Missing exact schema rows would establish only visibility to the authenticated account. | PRE01-T71 · §54 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-110 | Client and server versions distinguished. | PASS | Only client version 10.11.16 measured; live server version unavailable. | PRE01-T55 · §50 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-111 | MariaDB and MySQL compatibility boundary preserved. | PASS | Explicit mysql.exe result was client-only; no live MariaDB or compatibility conclusion inferred. | PRE01-T55 · §50 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-112 | No database credential disclosed. | PASS | Zero SQL or database write operations performed. | PRE01-T72 · §55 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-113 | No database modification performed. | PASS | Zero SQL or database write operations performed. | PRE01-T72 · §55 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-114 | No database server configuration change performed. | PASS | All nine selected XAMPP2 file hashes matched. | PRE01-T115 · §69 | Integrity or scope review | — |
| PRE01-AC-115 | Current argument construction inspected. | PASS | Inspected original query and exact Invoke-Captured array invocation. | PRE01-T73 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-116 | Historical quoting evidence preserved. | PASS | Original direct query succeeded in Core 7.7.0 and failed with exit 255 in Desktop 5.1. | PRE01-T74 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-117 | Direct-command behavior investigated. | PASS | Original direct query succeeded in Core 7.7.0 and failed with exit 255 in Desktop 5.1. | PRE01-T74 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-118 | Actual invocation-helper behavior investigated. | PASS | Original helper returned the expected ext path in Core and rejected the original argument in Desktop. | PRE01-T75 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-119 | Candidate safe query evaluated. | PASS | Corrected exact helper query returned the approved ext path with exit 0 in both shells. | PRE01-T76 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-120 | Applicable shell compatibility established or limited accurately. | PASS | Current actual VS Code integrated-terminal evidence still required. | PRE01-T77 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-121 | Defect confirmation distinguished from historical concern. | PASS | Original helper returned the expected ext path in Core and rejected the original argument in Desktop. | PRE01-T75 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-122 | Any correction limited to confirmed authorized behavior. | PASS | Source comparison confined to authorized verifier and three registered findings. | PRE01-T111 · §67 | Integrity or scope review | — |
| PRE01-AC-123 | Final ENV-RF01 disposition supported by evidence. | PASS | Corrected exact helper query returned the approved ext path with exit 0 in both shells. | PRE01-T76 · §56 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-124 | Current captured-result control flow inspected. | PASS | Baseline membership accepted ctype text despite a real native exit 7; final result guard inspected. | PRE01-T79 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-125 | Launch failure behavior tested. | PASS | Nonexistent native executable rejected by real capture helper. | PRE01-T80 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-126 | Nonzero exit behavior tested. | PASS | Real PHP exit 7 without stdout rejected. | PRE01-T82 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-127 | Partial-output false-PASS case tested. | PASS | Real PHP valid extension list followed by exit 7 rejected. | PRE01-T83 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-128 | Error-output false-PASS case tested. | PASS | Real PHP stdout plus stderr rejected. | PRE01-T85 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-129 | Empty-output behavior tested. | PASS | Real PHP successful empty output rejected. | PRE01-T86 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-130 | Malformed-output behavior tested. | PASS | Malformed punctuation and blank internal line cases rejected. | PRE01-T87 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-131 | Missing-extension behavior tested. | PASS | Executed actual required-membership loop against controlled ctype-only input; curl FAIL counted once. | PRE01-T88 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-132 | Valid successful output behavior tested. | PASS | Real PHP output admitted names and agreed with installed module list. | PRE01-T89 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-133 | Any correction limited to confirmed authorized behavior. | PASS | Source comparison confined to authorized verifier and three registered findings. | PRE01-T111 · §67 | Integrity or scope review | — |
| PRE01-AC-134 | Final ENV-RF02 disposition supported by evidence. | PASS | Real PHP output admitted names and agreed with installed module list. | PRE01-T89 · §57 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-135 | Existing default PHP status logic inspected. | PASS | Original activated run visibly emitted a warning for correct XAMPP2. | PRE01-T90 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-136 | Correct activated XAMPP2 status evaluated. | PASS | Real activated context returned PASS for executable, version and binary. | PRE01-T91 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-137 | Intentional unactivated XAMPP1 status evaluated. | PASS | Independent unactivated XAMPP1 resolved to INFO. | PRE01-T92 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-138 | Unexpected executable behavior tested. | PASS | Controlled unrelated executable outside activation yielded WARNING. | PRE01-T93 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-139 | Command shadowing behavior tested. | PASS | Real function shadowing yielded FAIL. | PRE01-T94 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-140 | Incorrect activated PHP behavior tested. | PASS | Controlled XAMPP1 while approved directory was first yielded FAIL. | PRE01-T95 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-141 | Missing PHP behavior tested. | PASS | Controlled missing command yielded BLOCKED. | PRE01-T96 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-142 | Status counters remain consistent. | PASS | Actual switch excerpt produced exact expected counter deltas for all five states. | PRE01-T97 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-143 | Any correction limited to confirmed authorized behavior. | PASS | Source comparison confined to authorized verifier and three registered findings. | PRE01-T111 · §67 | Integrity or scope review | — |
| PRE01-AC-144 | Final ENV-RF03 disposition supported by evidence. | PASS | Real activated context returned PASS for executable, version and binary. | PRE01-T91 · §58 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-145 | Original verifier execution recorded. | PASS | Original activated run exit 2, 0 failures, 1 warning, 3 unverified, 0 blocked. | PRE01-T99 · §60 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-146 | Final verifier execution recorded. | PASS | Final activated Core run exit 2, 0 failures, 0 warnings, 3 unverified, 0 blocked. | PRE01-T100 · §60 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-147 | Actual integrated-terminal verifier execution recorded. | BLOCKED | No current actual integrated-terminal verifier run; Desktop full-file launch denied in available shell. | PRE01-T110 · §64 | Runtime, controlled test or documented inspection | Mandatory current runtime evidence unavailable |
| PRE01-AC-148 | PowerShell syntax validation passed. | PASS | PowerShell parser returned zero errors for verifier. | PRE01-T98 · §59 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-149 | Exit 0 semantics verified. | PASS | Exact exit decision in controlled child with all counters zero returned 0. | PRE01-T101 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-150 | Exit 1 semantics verified. | PASS | Exact exit decision with failures=1 returned 1. | PRE01-T102 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-151 | Exit 2 warning semantics verified. | PASS | Exact exit decision with warnings=1 returned 2. | PRE01-T103 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-152 | Exit 2 unverified semantics verified. | PASS | Exact exit decision with unverified=1 returned 2. | PRE01-T104 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-153 | Exit 2 blocked semantics verified. | PASS | Exact exit decision with blocked=1 returned 2. | PRE01-T105 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-154 | Failure precedence verified. | PASS | Exact exit decision with failures=1 and warnings=1 returned 1. | PRE01-T106 · §61 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-155 | Existing loaded-INI validation preserved. | PASS | Real PHP -n returned no loaded INI and validator rejected it. | PRE01-T107 · §59 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-156 | Existing extension-directory validation preserved. | PASS | Actual unrelated PHP_BINDIR value rejected as extension directory. | PRE01-T108 · §59 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-157 | Existing approved executable validation preserved. | PASS | Activated Get-Command and PHP_BINARY both matched approved executable. | PRE01-T109 · §59 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-158 | No legitimate warning suppressed to force exit 0. | PASS | No authentic warning was removed to force 0; activated XAMPP2 classification changed and three live unverified results remain. | PRE01-T100 · §60 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-159 | Separate PRE-01 evidence coverage explained. | PASS | PRE-01 live and owner evidence obligations extend beyond the existing verifier. | PRE01-T100 · §60 | Runtime, controlled test or documented inspection | — |
| PRE01-AC-160 | Any verifier modification fully traceable to authorized findings. | PASS | Source comparison confined to authorized verifier and three registered findings. | PRE01-T111 · §67 | Integrity or scope review | — |
| PRE01-AC-161 | Protected activation script unchanged. | PASS | All four explicitly protected technical files have matching hashes. | PRE01-T112 · §67 | Integrity or scope review | — |
| PRE01-AC-162 | Protected PHP wrapper unchanged. | PASS | All four explicitly protected technical files have matching hashes. | PRE01-T112 · §67 | Integrity or scope review | — |
| PRE01-AC-163 | Protected Composer wrapper unchanged. | PASS | All four explicitly protected technical files have matching hashes. | PRE01-T112 · §67 | Integrity or scope review | — |
| PRE01-AC-164 | Protected VS Code settings unchanged. | PASS | All four explicitly protected technical files have matching hashes. | PRE01-T112 · §67 | Integrity or scope review | — |
| PRE01-AC-165 | All other protected project files unchanged. | PASS | All protected project documentation hash comparisons matched. | PRE01-T113 · §67 | Integrity or scope review | — |
| PRE01-AC-166 | Selected XAMPP1 files unchanged. | PASS | All nine selected XAMPP1 file hashes matched. | PRE01-T114 · §69 | Integrity or scope review | — |
| PRE01-AC-167 | Selected XAMPP2 configuration and binary files unchanged. | PASS | All nine selected XAMPP2 file hashes matched. | PRE01-T115 · §69 | Integrity or scope review | — |
| PRE01-AC-168 | Persistent User PATH unchanged. | PASS | Persistent User PATH SHA-256 matched baseline. | PRE01-T116 · §70 | Integrity or scope review | — |
| PRE01-AC-169 | Persistent Machine PATH unchanged. | PASS | Persistent Machine PATH SHA-256 matched baseline. | PRE01-T117 · §70 | Integrity or scope review | — |
| PRE01-AC-170 | No unauthorized server configuration change. | PASS | No server configuration was written; selected config hashes matched. | PRE01-T115 · §69 | Integrity or scope review | — |
| PRE01-AC-171 | No unauthorized service restart. | PASS | No service start, stop or restart command was issued. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-172 | Temporary fixtures removed. | PASS | Fixtures ran in memory or child command text; no temporary project files remained. | PRE01-T118 · §66 | Integrity or scope review | — |
| PRE01-AC-173 | Temporary diagnostic removed. | NOT APPLICABLE | Web diagnostic not created, so cleanup unnecessary. | PRE01-T119 · §66 | Integrity or scope review | No diagnostic created |
| PRE01-AC-174 | Temporary credentials or tokens not persisted. | PASS | No credential or token was generated or persisted. | PRE01-T118 · §66 | Integrity or scope review | — |
| PRE01-AC-175 | No unauthorized persistent file created. | PASS | Only the authorized new report was added. | PRE01-T121 · §71 | Integrity or scope review | — |
| PRE01-AC-176 | No unauthorized existing file modified. | PASS | All changes confined to one verifier and eight authorized documents. | PRE01-T122 · §71 | Integrity or scope review | — |
| PRE01-AC-177 | No existing file deleted. | PASS | No original inventory entry was deleted. | PRE01-T123 · §71 | Integrity or scope review | — |
| PRE01-AC-178 | Final file inventory recorded. | PASS | 147 initial and 148 final files; nine scope-limited modifications and one report. | PRE01-T120 · §71 | Integrity or scope review | — |
| PRE01-AC-179 | Rollback requirements satisfied where applicable. | PASS | All nine authorized existing originals have verified recovery copies. | PRE01-T03 · §14 | Integrity or scope review | — |
| PRE01-AC-180 | Concurrent owner changes protected. | PASS | Every edit required the original hash and unique source match. | PRE01-T122 · §71 | Integrity or scope review | — |
| PRE01-AC-181 | ENVIRONMENT_SETUP.md synchronized. | PASS | Environment guide records the corrected verifier and open runtime checks. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-182 | PROJECT_STATUS.md synchronized. | PASS | Project status records PRE-01 conditionally verified and later gates pending. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-183 | Applicable decision records synchronized. | PASS | Decision register records owner acceptance and bounded authorization. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-184 | KNOWN_ISSUES.md synchronized. | PASS | Known issues records verified corrections and current limitations. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-185 | TASK_REGISTER.md synchronized. | PASS | Task register updates PRE-01 status and handoff only. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-186 | Review finding resolution plan synchronized. | PASS | Review plan appends all three current dispositions. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-187 | Roadmap navigation updated. | PASS | Roadmap index links this report. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-188 | Changelog updated. | PASS | Changelog notes 7 December PRE-01 changes. | §72 | Documentation or workspace comparison | — |
| PRE01-AC-189 | Historical reports preserved. | PASS | Both historical ENV reports retained initial hashes. | PRE01-T113 · §67 | Integrity or scope review | — |
| PRE01-AC-190 | Existing dependency matrix unchanged. | PASS | Dependency matrix hash remained unchanged. | PRE01-T113 · §67 | Integrity or scope review | — |
| PRE01-AC-191 | Existing database design unchanged. | PASS | Database design source hashes remained unchanged. | PRE01-T113 · §67 | Integrity or scope review | — |
| PRE01-AC-192 | DB-A01–03 remain proposed. | PASS | DB-A01–03 remain proposed. | PRE01-T113 · §67 | Integrity or scope review | — |
| PRE01-AC-193 | DEC-014 remains mandatory and pending. | PASS | DEC-014 remains mandatory and pending. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-194 | All 52 DEC-014 scenarios remain unexecuted. | PASS | Zero of 52 DEC-014 scenarios executed. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-195 | All 150 application requirements remain NOT IMPLEMENTED. | PASS | All 150 requirements remain NOT IMPLEMENTED. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-196 | No security risk accepted. | PASS | No security risk acceptance was recorded. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-197 | No Git initialization performed. | PASS | No Git initialization performed. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-198 | No application implementation performed. | PASS | No application implementation performed. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-199 | PRE-02 not started. | PASS | No PRE-02, PRE-03 or PSD-010 execution. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-200 | PRE-03 not started. | PASS | No PRE-02, PRE-03 or PSD-010 execution. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-201 | PSD-010 not started. | PASS | No PRE-02, PRE-03 or PSD-010 execution. | PRE01-T125 · §74 | Integrity or scope review | — |
| PRE01-AC-202 | Complete validation report created. | PASS | One authorized PRE-01 report produced with 75 sections. | §75 | Documentation or workspace comparison | — |
| PRE01-AC-203 | All specified tests individually reported. | PASS | All 125 mandatory test IDs are individually reported. | §62 | Documentation or workspace comparison | — |
| PRE01-AC-204 | All acceptance criteria individually reported. | PASS | All 206 PRE-01 acceptance IDs are individually reported. | §63 | Documentation or workspace comparison | — |
| PRE01-AC-205 | Remaining owner-assisted evidence clearly identified. | PASS | Owner terminal, process/listener, safe web and SQL procedures supplied. | §64 | Documentation or workspace comparison | — |
| PRE01-AC-206 | Final readiness classification supported by actual evidence. | PASS | Outstanding current evidence keeps the readiness gate unpassed. | §75 | Documentation or workspace comparison | — |

## 64. Owner-assisted evidence requirements

Open a new PSD VS Code integrated terminal with the intended profile. Send the following output, omitting unrelated environment values.

~~~powershell
Get-Location
$PSVersionTable.PSEdition
$PSVersionTable.PSVersion
Get-Variable PSNativeCommandArgumentPassing -ValueOnly -ErrorAction SilentlyContinue
Get-Command php -All | Select-Object CommandType,Name,Source
where.exe php
php -v
php -r 'echo PHP_BINARY, PHP_EOL;'
php -r 'echo php_ini_loaded_file(), PHP_EOL;'
php -r "echo ini_get('extension_dir'), PHP_EOL;"
"Extension query exit: $LASTEXITCODE"
& 'C:\newserver\xampp2\htdocs\psd\scripts\verify-environment.ps1'
"Verifier exit: $LASTEXITCODE"
~~~

In the above block, the edition and version values can also be shown with `$PSVersionTable.PSEdition` and `$PSVersionTable.PSVersion` directly. The `&` invocation of a script file retains the caller and exposed the exit code in Core. If the script is denied in the owner shell, provide the error and leave policy unchanged.

In the owner session, collect live executable and listener ownership before any web diagnostic. If access is denied, report the denial without elevating automatically.

~~~powershell
$services = Get-CimInstance Win32_Process -Filter "Name='httpd.exe' OR Name='mysqld.exe' OR Name='mariadbd.exe'"
$services | Select-Object Name,ProcessId,ParentProcessId,ExecutablePath
if ($services) {
    Get-NetTCPConnection -State Listen |
        Where-Object { $_.OwningProcess -in $services.ProcessId } |
        Select-Object LocalAddress,LocalPort,OwningProcess
}
~~~

Once listener provenance and local routing are established, resume the authorized controlled loopback diagnostic with mandatory cleanup. For database evidence, paste only the outputs of these read-only statements from an existing authenticated owner session. Leave credentials, unrelated databases and full exports out of the evidence.

~~~sql
SELECT VERSION() AS server_version, @@version_comment AS version_comment,
       @@hostname AS server_hostname, @@port AS server_port,
       @@basedir AS base_directory, @@datadir AS data_directory;
SELECT DATABASE() AS current_database, @@character_set_server AS character_set_server,
       @@collation_server AS collation_server,
       @@character_set_database AS character_set_database,
       @@collation_database AS collation_database;
SELECT @@default_storage_engine AS default_storage_engine;
SHOW ENGINES;
SHOW GLOBAL VARIABLES WHERE Variable_name IN
('sql_mode','innodb_file_per_table','max_allowed_packet','lower_case_table_names',
 'character_set_server','collation_server','default_storage_engine','time_zone','system_time_zone',
 'transaction_isolation','tx_isolation','innodb_strict_mode','max_connections','wait_timeout');
SHOW SESSION VARIABLES WHERE Variable_name IN ('time_zone','transaction_isolation','tx_isolation');
SELECT @@SESSION.sql_mode AS session_sql_mode, @@SESSION.time_zone AS session_time_zone,
       DATABASE() AS current_database;
SELECT SCHEMA_NAME FROM information_schema.SCHEMATA
WHERE BINARY SCHEMA_NAME IN ('psd_db','psd_test_db');
~~~

## 65. Rollback execution or readiness

No rollback was necessary. The original verifier and eight documentation files are recoverable from `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-rollback-ow4a1uvygdf`. Before restoring, confirm no intervening owner edits and match the backup hash to §13. Restore only the affected authorized file and recheck its SHA-256. No execution-policy changes were made.

## 66. Temporary artifact cleanup

Controlled fixtures were evaluated in memory and local child command text. No diagnostic, token, fixture file, or project temporary artifact remains. The verified backups are retained separately for rollback.

## 67. Protected technical file comparison

| Path | Initial SHA-256 |
|---|---|
| `.vscode/settings.json` | `81CE0D290FFB1395670C3CE05A6867A921D141AB57DDD033C5D5CB2A195A81D4` |
| `scripts/composer.ps1` | `C47AD069D81346A98A4EB10D341BE424913E995DA5FB306A0E464187F1CC1BD4` |
| `scripts/php.ps1` | `9F6FDBD4119569A70F6D67365EE1D904DFB0C9C74FCC70BBE90E95B9FCC6F6BD` |
| `scripts/psd-env.ps1` | `1B279D2EE65FBD65AEA1A1228B8932BF160D4B9E574C88C23CDAE5B8ABF35C66` |

All four baseline hashes matched final hashes.

## 68. Protected documentation comparison

All 138 protected files matched their baseline SHA-256 in §13, including both historical reports, foundational documents, dependencies and security evidence.

## 69. Selected XAMPP file integrity comparison

| Path | Initial SHA-256 |
|---|---|
| `C:/newserver/xampp1/apache/bin/httpd.exe` | `7BD994AE100F079C7C2E36414EC40C059B38D440F0C48E89C0946896C8B0AEEA` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-vhosts.conf` | `EE7665372F19F36E768F24B028CDECBC8D86C69AE79F96281D771CF58AB508B4` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-xampp.conf` | `43092484C1B57D38C36A18AECEE0A5BC2DA34A0745008B8BCCDAA3A617B686E0` |
| `C:/newserver/xampp1/apache/conf/httpd.conf` | `D12C5BEC106D066191C7DC12CFB53FEDF5B02E7ECD2D2828BD528E78A38FA9B3` |
| `C:/newserver/xampp1/mysql/bin/my.ini` | `08494D6959F4D5CFBAA70754D0315F7F95BFD060E77512E5057BAE8B15D7DE02` |
| `C:/newserver/xampp1/mysql/bin/mysql.exe` | `A60D3CBC24984E3C1C5DEE3726ABC685EC6FFF58BCE3FBD763F9261C652FB73D` |
| `C:/newserver/xampp1/mysql/bin/mysqld.exe` | `EE6380DB7277E0A4EBE0FF255EDD846EB3B4EE604804CF5DB3BDDE1BE44B7E8A` |
| `C:/newserver/xampp1/php/php.exe` | `5C4299B797C300801081A1DA3E902023F5B7E4C33E638009BFAEFC863B736866` |
| `C:/newserver/xampp1/php/php.ini` | `0EE3359E19D383A71EBB834288EA06732ACBD3C7B7C0D7CF960B7520228C783D` |
| `C:/newserver/xampp2/apache/bin/httpd.exe` | `24D8F83023ECB36A9917C31BB74DF309B2E3643FC65CB35324CA90AF1417D696` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-vhosts.conf` | `051E17AD3225001C77494AA88DFBE833C944E6ED0A65450A56E1B5699AC0CE3F` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-xampp.conf` | `768EA1B075FA7F61DB3FAFC30B3CF0D13DD96D640FB831C34630CE1B07420D2F` |
| `C:/newserver/xampp2/apache/conf/httpd.conf` | `D4FD5AB28E9FAF90B117D3AABA12316B9E6E93C818E8D1611FB4B89CAE1538A7` |
| `C:/newserver/xampp2/mysql/bin/my.ini` | `72825B495B35B768EB370E1AA20F8EA5DDFD1259C2796C8118B4EF6CEB70BBE9` |
| `C:/newserver/xampp2/mysql/bin/mysql.exe` | `FAB7BC62528775096324F493AC1E1EF82B59D1A7B365B36D2E2EAAD1D07C40E9` |
| `C:/newserver/xampp2/mysql/bin/mysqld.exe` | `0EB36804D9B4EE1F8EF42E20510D130F8EE73F078A331E218DB7A2EBD3170032` |
| `C:/newserver/xampp2/php/php.exe` | `607E8D59868CF7656E232C58105CF765FD2014DB347EB28E300BD97E64BA0374` |
| `C:/newserver/xampp2/php/php.ini` | `CAD7904D9B494252B5ABCECA32BA66EFAD18083BEF1E1A99A180003DCC4BBD9C` |
| `C:\WINDOWS/System32/drivers/etc/hosts` | `6F1DBA52FB19A7469C7BA4CFBD823523293785BBA65AB9161DDE859BAD9A635B` |

All listed external hashes matched at final comparison. These hashes cover selected files, not whole installations.

## 70. Persistent PATH integrity comparison

Initial and final User, Machine and fresh Process PATH hashes matched §23. Scope-by-scope execution policy also matched.

## 71. Final workspace inventory

147 initial files, 148 final files, nine authorized existing modifications, one authorized new report. Zero unauthorized additions, modifications or deletions.

## 72. Governance document synchronization

Synchronized CHANGELOG.md, the environment guide, project status, decision register, known issues, roadmap index, task register and independent review plan. Both ENV reports remained byte-identical.

## 73. Preserved architecture, database and roadmap baselines

Protected architecture, standards, requirements and database design matched by hash. 150 requirements remain NOT IMPLEMENTED. DB-A01–03 remain proposed. DEC-014 remains mandatory and pending with all 52 scenarios unexecuted. The 67-task graph, 124 hard and three conditional edges and zero-cycle baseline remain unchanged.

## 74. Remaining risks, blockers and PRE-02 handoff

Owner evidence is required for the current VS Code terminal, live Apache and MariaDB PID/executable/listener ownership, web PHP diagnostics after safe routing is established, and authenticated read-only MariaDB metadata. On-disk Apache config points to XAMPP2 htdocs and declares ports 80/443. No new source defect beyond ENV-RF01–03 was confirmed. PRE-02 HTTP exposure work remains blocked until PRE-01 readiness and acceptance, and requires separate authorization. PRE-03 and PSD-010 remain unstarted and gated.

## 75. Final PRE-01 classification

**VERIFIED WITH CONDITIONS — OWNER EVIDENCE PENDING.** PRE-01 has not passed its readiness gate. Verification can resume on the owner evidence listed in §64.

| Measure | Result |
|---|---:|
| Initial / final workspace files | 147 / 148 |
| Existing documents authorized / modified | 8 / 8 |
| New reports | 1 |
| Technical files inspected / modified | 5 / 1 |
| Protected technical files unchanged | 4 |
| Protected project files checked / unchanged | 138 / 138 |
| Selected XAMPP1 files checked / unchanged | 9 / 9 |
| Selected XAMPP2 files checked / unchanged | 9 / 9 |
| Disposable artifacts created / removed / remaining | 0 / 0 / 0 |
| Unauthorized additions / modifications / existing deletions | 0 / 0 / 0 |
| Specified tests / executed with a disposition | 125 / 92 |
| Tests passed / failed / blocked / unverified / not applicable | 87 / 0 / 30 / 5 / 3 |
| Acceptance criteria specified | 206 |
| Acceptance criteria passed / partial / failed / blocked / not applicable | 161 / 4 / 0 / 37 / 4 |
| Original findings investigated / corrected / closed without correction / open | 3 / 3 / 0 / 0 |
| New review findings | 0 |
| Owner-assisted evidence groups remaining | 4 |
| Database write operations / implemented application requirements / executed DEC-014 scenarios | 0 / 0 / 0 |

The executed count includes PASS and attempted UNVERIFIED test objectives. Blocked or inapplicable objectives were not completed. Four owner evidence groups are current VS Code, live process/listeners, controlled web runtime after the safety gate, and authenticated database metadata. The retained rollback backups are separate from disposable artifacts.


## Owner evidence reconciliation

**Current classification: PARTIAL — ADDITIONAL VERIFICATION OR CORRECTION REQUIRED.** Owner-executed evidence was supplied after the Codex execution and architect-reviewed. The original 75 sections, results, counts and limitations above remain the historical Codex record. The owner’s complete submission is preserved below. Codex independently performed only the scoped Composer capture and current local accessibility checks during this reconciliation. PRE-01 remains unaccepted.

### Consolidated verification matrix

| Area | Current evidence | Disposition |
|---|---|---|
| Standalone PowerShell | Desktop 5.1.26100.9711 ConsoleHost, CLR 4.0.30319.42000; unactivated XAMPP1 PHP 8.3.35 with matching INI and ext | Verified by owner |
| Actual VS Code integrated terminal | Desktop 5.1.26100.9711 in PSD root; XAMPP2 PHP 8.4.27 CLI ZTS x64, Zend 4.4.27 before XAMPP1; correct XAMPP2 PHP_BINARY, INI and ext; ext query exit 0 | Verified by owner |
| Original Codex Desktop full-script attempt | AuthorizationManager UnauthorizedAccess and exit 1 before script output | Historical context-specific restriction. Owner Desktop sessions later ran the script successfully through its checks and returned their own exit 1 summaries. |
| Required extensions | Owner final verifier listed 13 required and nine feature extensions; OPcache disabled | Positive evidence corroborated; original negative controls retained |
| Composer direct wrappers | --version and -vvv --version under approved PHP each returned Composer 2.10.3 and exit 0 | Verified by owner |
| Composer verifier | Failed on both owner Desktop runs even though direct invocation returned exit 0 | PRE01-F01 confirmed, open and authorization-gated |
| Toolchain | PHP 8.4.27, Composer 2.10.3, Node.js 24.15.0, npm 11.12.1, Git 2.52.0.windows.1 | Owner evidence agrees with Codex |
| Apache processes and sockets | XAMPP2 httpd.exe PIDs 24324 and 23308; 24324 owns wildcard IPv4/IPv6 TCP 80 and 443 | Verified point-in-time. On-disk Apache is 2.4.65 Win64. Effective live routing and web PHP remain unverified. |
| MariaDB process and sockets | XAMPP2 mysqld.exe PID 24264 owns wildcard IPv4/IPv6 TCP 3306 | Verified point-in-time |
| Authenticated MariaDB | Existing owner phpMyAdmin at 127.0.0.1 returned 10.11.16-MariaDB, version comment MariaDB Server, port 3306, XAMPP2 base/data paths | Verified by owner; server hostname was omitted |
| Database defaults | utf8mb4, utf8mb4_general_ci, InnoDB, file-per-table and InnoDB strict mode ON | Verified by owner |
| Global/session SQL mode | Both tested strict flags absent in both scopes; exact complete strings truncated | Partial, request only missing fields |
| Visibility | Neither exact PSD schema name was visible to the authenticated account | Verified account scope; no server-wide absence claim |
| Actual Apache-served PHP | No eligible loopback diagnostic or HTTP output | BLOCKED, see remaining requirements |

### Historical and owner verifier results

| Execution | Exit | Failures | Warnings | Unverified | Blocked | Provenance |
|---|---:|---:|---:|---:|---:|---|
| Original activated Core 7.7.0 | 2 | 0 | 1 | 3 | 0 | Original Codex execution |
| Final activated Core 7.7.0 | 2 | 0 | 0 | 3 | 0 | Original Codex execution |
| Desktop 5.1 full file in Codex scope | 1 | — | — | — | — | AuthorizationManager denied script launch before verifier output |
| Standalone Desktop 5.1 | 1 | 1 | 0 | 1 | 0 | Owner verifier found Apache and MariaDB process paths. Live database metadata remained unverified inside the script. |
| Activated VS Code Desktop 5.1 | 1 | 1 | 0 | 3 | 0 | Owner verifier could not confirm process paths in this shell. Live metadata remained unverified inside the script. |

Both owner runs reported FAIL for Composer. Subsequent read-only process and phpMyAdmin observations supply separate evidence and leave those exits unchanged. The owner’s interactive else parsing error occurred after the listener query had returned results and did not invalidate them.

### PRE01-F01 root cause and bounded correction proposal

The affected paths are [Invoke-Captured](../../scripts/verify-environment.ps1#L23) and the [Composer verifier block](../../scripts/verify-environment.ps1#L166). The existing helper sets ErrorActionPreference to Stop and merges stderr with stdout using 2>&1. The Composer caller tests the returned ExitCode. No Composer version parser is currently involved.

Codex executed the unchanged helper and, separately, the same absolute PHP executable with the same absolute Composer PHAR and --version using native process capture with separate streams. Both inherited and process-local XAMPP2-first PATH inputs gave identical results.

| PowerShell | Native process exit | Separate stdout | Separate stderr | Existing helper |
|---|---:|---|---|---|
| Core 7.7.0 | 0 | Composer 2.10.3 version line | PHP 8.4.27 and XAMPP2 path, then ordinary diagnostic advice on the next line | Launched=True, ExitCode=0, HasError=True, combined multiline output |
| Desktop 5.1.26100.9711 | 0 | Same Composer version line | Same two normal lines | Launched=False, ExitCode=null, HasError=True, output only PHP version/path line |

This reproduces the owner’s failure: Desktop promotes the first redirected native stderr record into the helper’s exception path before it saves the native exit code. The result reports Launched=False even though the PHP process started and Composer exited 0. Core preserves exit 0 with the same stderr and therefore passes the existing Composer exit check. The confirmed fault is capture semantics. Multiline formatting, Composer installation, version mismatch, and PATH ordering did not cause the reproduced result.

Request explicit authorization to modify only the Composer verification path in scripts/verify-environment.ps1. Proposed correction: use the fixed approved PHP/PHAR invocation with separate stdout and stderr capture, a bounded process wait, and the actual native exit code. Require successful launch, exit 0, and a valid Composer version line. Keep bounded stderr diagnostics available without treating an ordinary stderr informational line as automatic failure. Retain the shared strict capture behavior for the extension and PHP path checks.

Test the positive multiline-stderr case in Desktop 5.1 and Core, unactivated and activated owner environments, and the existing direct wrapper. Negative cases: launch failure, nonzero exit with valid-looking stdout, timeout, missing or malformed version output, missing PHAR, and wrong PHP target. Regress ENV-RF01–03 and exit 0/1/2. Before any future edit, back up and hash the exact verifier outside htdocs. Restore only that verified saved version if checks regress and no intervening owner edit would be overwritten. No correction was applied during reconciliation.

### ENV-RF01–03 reconciliation

- **ENV-RF01 · RESOLVED — CORRECTED AND VERIFIED.** The previous Desktop 5.1 failure and Core reproduction remain recorded. The owner’s actual Desktop 5.1 integrated terminal reported the approved ext path and native exit 0, and the corrected verifier reported the path successfully.
- **ENV-RF02 · RESOLVED — CORRECTED AND VERIFIED.** The active source checks launch, exit, captured errors and output before membership. Original isolated failed launch, nonzero and partial output, stderr, empty and malformed negative checks remain the negative-path evidence. The owner’s loaded-extension list is additional positive evidence.
- **ENV-RF03 · RESOLVED — CORRECTED AND VERIFIED.** Owner standalone verifier reported intentional XAMPP1 INFO and actual VS Code verifier reported approved activated XAMPP2 PASS. Original wrong-target, shadowing, missing and counter tests remain valid.

### Findings register

| Finding | Severity | Title | Evidence | Disposition |
|---|---|---|---|---|
| PRE01-F01 | High · readiness blocker | Composer verifier false negative | Desktop 5.1 discards the native exit when normal stderr triggers the capture exception. Both owner full runs exited 1; wrappers exited 0. | Open. Separate authorization for a Composer-only verifier correction and retest. |
| PRE01-F02 | Medium · proposed | SQL Strict Mode Disabled | Neither STRICT_TRANS_TABLES nor STRICT_ALL_TABLES is set globally or in the observed session. InnoDB strict mode is ON separately. | Open downstream. Validate Laravel connection-level strictness and data-integrity behavior during separately authorized database configuration. |
| PRE01-F03 | Low · proposed | Maximum Allowed Packet | 1,048,576 bytes (1 MiB). | Open downstream. Validate bulk import/export and metadata payload sizes before selecting any limit. |
| PRE01-F04 | Medium · proposed | Wildcard Network Bindings | Apache and MariaDB owned wildcard IPv4/IPv6 listeners. Reachability remains untested. | Open downstream security review; preserve the PRE-02 authorization gate. The PRE-01 diagnostic still requires independent loopback and routing safeguards. |
| PRE01-F05 | Low · proposed | Database Time Zone | System Asia/Dhaka; global and session SYSTEM. | Open downstream. Verify UTC handling for licensing, audits, schedules and persisted timestamps. |
| PRE01-F06 | Low · proposed | Table Name Case Handling | lower_case_table_names=1 in local MariaDB. | Open downstream. Preserve lowercase identifiers and verify Linux/cPanel behavior. |

The tested SQL strict-mode flags were absent globally and in the session. Data acceptance may differ when a connection uses permissive modes. Validate connection-level strictness and representative invalid input separately. InnoDB strict mode ON does not establish SQL strict mode. The later server settings observations constrain future bulk workloads, UTC handling and portability. No setting was changed or newly approved. Wildcard listeners establish binding only; firewall, router, authentication and access-control evidence remains separate.

### Remaining targeted evidence

1. **Composer:** Explicit authorization for the PRE01-F01 correction and scoped tests above. A post-correction owner Desktop/VS Code verifier result is required.
2. **Web PHP:** Establish a directly reachable approved local endpoint and effective PHP routing, including the relevant active vhost, aliases, access controls and any proxy or forwarded-address behavior. This reconciliation attempted a direct TCP connection to 127.0.0.1:80 and the shell denied socket access. Owner listeners are wildcard, so the bind itself cannot secure the diagnostic. Proceed under existing authorization only when effective loopback isolation can be established with the exact peer address, no trust in client forwarding headers, an unpredictable short-lived additional safeguard where appropriate, a bounded direct request without an external proxy or redirects, and independent cleanup verification. Capture HTTP status and only the allowed PHP/SAPI/INI/extension/OPcache and relevant identity fields. Remove the unique endpoint unconditionally and verify absence and no served metadata. No diagnostic file, token or HTTP response was created in this reconciliation. This remains distinct from PRE-02.
3. **SQL mode:** From the same authenticated owner session, copy only the complete values from the following read-only query using phpMyAdmin’s full-text display. The query also obtains the previously omitted server hostname and relevant session isolation metadata, without repeating verified fields. The previously observed prefix remains NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTIO… and is insufficient to infer the complete strings.

~~~sql
SELECT @@GLOBAL.sql_mode AS global_sql_mode,
       @@SESSION.sql_mode AS session_sql_mode,
       @@hostname AS server_hostname;
SHOW SESSION VARIABLES
WHERE Variable_name IN ('tx_isolation', 'transaction_isolation');
~~~

The primary metadata query returned a row with DATABASE() NULL and session time zone SYSTEM. The separate phpMyAdmin #1046 message has no established cause and does not invalidate that row. If no default database is selected, database-level character set/collation is not asserted. The authenticated server values were utf8mb4 and utf8mb4_general_ci. No server changes, database creation, Codex database connection, or SQL writes occurred.

### Applicable test reconciliation

Each affected original test is reconciled below. Unlisted rows retain the original Codex evidence and disposition. Test execution and readiness are distinct: PRE01-T110 passed as observed execution, and PRE01-T100 failed the expected final verifier behavior.

| Test | Objective | Original Codex | Consolidated | Reconciled evidence |
|---|---|---|---|---|
| PRE01-T06 | Record actual integrated-terminal environment | BLOCKED | PASS | Owner actual VS Code Desktop 5.1.26100.9711, PSD root, automated activation and approved PHP confirmed. |
| PRE01-T07 | Record native argument-passing behavior | PASS | PASS | The owner actual Desktop 5.1 query exited 0 with corrected quoting. Original controlled Core 7.7.0 and Desktop 5.1 comparison remains valid. |
| PRE01-T08 | Verify activated PHP command resolution | PASS | PASS | Owner Get-Command and where selected XAMPP2 first, followed by XAMPP1. |
| PRE01-T10 | Verify unactivated comparison behavior where available | PASS | PASS | Owner standalone ConsoleHost was unactivated and selected XAMPP1 PHP 8.3.35, with its matching INI and ext query exit 0. |
| PRE01-T11 | Verify XAMPP1 command entry preservation | PASS | PASS | Owner integrated resolution preserved XAMPP1 after XAMPP2. |
| PRE01-T20 | Actual extension directory | PASS | PASS | Expected XAMPP2 ext directory with exit 0 in the actual owner Desktop 5.1 VS Code terminal. |
| PRE01-T21 | Required extension availability | PASS | PASS | All 13 required and nine feature extensions loaded in owner verifier evidence. Original negative-path evidence remains separate. |
| PRE01-T26 | Composer exact version | PASS | PASS | Owner direct and verbose wrapper runs reported Composer 2.10.3, PHP 8.4.27, native exit 0. |
| PRE01-T27 | Composer wrapper PHP association | PASS | PASS | Both successful owner wrapper outputs identified the approved XAMPP2 PHP executable and PHP 8.4.27. |
| PRE01-T28 | Composer wrapper exit-status behavior | PASS | PASS | Owner direct and verbose wrapper exited 0. Original Codex negative wrapper command exited 1. |
| PRE01-T35 | Historical version comparison | PASS | PASS | Owner versions agree with the original Codex CLI/toolchain observations. Live Apache/PHP and the Composer verifier are assessed separately. |
| PRE01-T36 | Discover live Apache process | UNVERIFIED | PASS | Owner CIM found XAMPP2 httpd PIDs 24324 and 23308, parent PIDs 23508 and 24324 respectively. |
| PRE01-T37 | Establish Apache executable provenance | BLOCKED | PASS | Owner CIM mapped both httpd processes to C:\newserver\xampp2\apache\bin\httpd.exe. |
| PRE01-T38 | Establish relevant configuration provenance | UNVERIFIED | UNVERIFIED | Owner confirmed live executable and sockets. Effective virtual host, effective loaded configuration and loopback-only diagnostic routing remain unverified. |
| PRE01-T39 | Verify Apache version and build | PASS | PASS | Owner mapped both httpd PIDs to the installed XAMPP2 Apache binary; its version is 2.4.65 Win64. |
| PRE01-T40 | Verify listening endpoint ownership | UNVERIFIED | PASS | Owner mapped wildcard IPv4 and IPv6 port 80 and 443 listeners to Apache PID 24324. |
| PRE01-T41 | Establish diagnostic safety preconditions | BLOCKED | BLOCKED | Owner supplies wildcard listeners but effective loopback-only isolation, proxy topology and directly reachable local endpoint remain unproved. Current Codex loopback TCP probe was denied. |
| PRE01-T42 | Verify diagnostic loopback access restriction | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T43 | Verify actual web PHP version | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T44 | Verify actual web PHP SAPI | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T45 | Verify actual web PHP loaded INI | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T46 | Verify actual web PHP extension directory | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T47 | Verify required web PHP extensions | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T48 | Compare CLI and web runtime observations | BLOCKED | BLOCKED | Blocked: wildcard listener ownership and executable provenance are established, but effective request isolation and a directly reachable local endpoint are not yet established. No PHP diagnostic was created. |
| PRE01-T49 | Verify diagnostic file removal | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No PHP diagnostic file was created; no deletion was needed. |
| PRE01-T50 | Verify diagnostic metadata no longer available | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No diagnostic URL or metadata response existed to retest. |
| PRE01-T51 | Discover live database server process | UNVERIFIED | PASS | Owner CIM found mysqld PID 24264, parent 23508. |
| PRE01-T52 | Establish database executable provenance | BLOCKED | PASS | Owner mapped mysqld to C:\newserver\xampp2\mysql\bin\mysqld.exe; authenticated XAMPP2 base/data paths corroborate provenance. |
| PRE01-T53 | Verify database listening endpoint | UNVERIFIED | PASS | Owner mapped :: and 0.0.0.0 port 3306 listeners to PID 24264. |
| PRE01-T54 | Establish authorized authenticated connection | BLOCKED | PASS | Owner supplied read-only query outputs from an existing authenticated phpMyAdmin connection at 127.0.0.1. |
| PRE01-T55 | Verify actual server version | BLOCKED | PASS | Authenticated version is 10.11.16-MariaDB; version comment MariaDB Server, port 3306. Hostname was not in the submitted identity query. |
| PRE01-T56 | Verify server base directory | BLOCKED | PASS | Authenticated @@basedir was C:/newserver/xampp2/mysql. |
| PRE01-T57 | Verify server data directory | BLOCKED | PASS | Authenticated @@datadir was C:\newserver\xampp2\mysql\data\. |
| PRE01-T58 | Verify server character set | BLOCKED | PASS | Authenticated global character_set_server=utf8mb4. |
| PRE01-T59 | Verify server collation | BLOCKED | PASS | Authenticated global collation_server=utf8mb4_general_ci. |
| PRE01-T60 | Verify default storage engine | BLOCKED | PASS | Authenticated global default_storage_engine=InnoDB; SHOW ENGINES marked it DEFAULT. |
| PRE01-T61 | Verify InnoDB availability | BLOCKED | PASS | SHOW ENGINES reports InnoDB DEFAULT with Transactions, XA and Savepoints YES. Application and foreign-key behavior were not exercised. |
| PRE01-T62 | Verify global SQL mode | BLOCKED | UNVERIFIED | Global SQL mode prefix only was visible. Both strict mode membership flags were 0; exact global string remains unverified. |
| PRE01-T63 | Verify session SQL mode | BLOCKED | UNVERIFIED | Session SQL mode prefix only was visible. Both strict mode membership flags were 0; exact session string remains unverified. |
| PRE01-T64 | Verify innodb_file_per_table | BLOCKED | PASS | Authenticated global innodb_file_per_table=ON. |
| PRE01-T65 | Verify max_allowed_packet | BLOCKED | PASS | Authenticated global max_allowed_packet=1048576 bytes (1 MiB). |
| PRE01-T66 | Verify lower_case_table_names | BLOCKED | PASS | Authenticated global lower_case_table_names=1. |
| PRE01-T67 | Verify relevant timezone metadata | BLOCKED | PASS | Global and session time_zone=SYSTEM; system_time_zone=Asia/Dhaka. |
| PRE01-T68 | Verify relevant transaction isolation metadata | BLOCKED | PASS | Authenticated global tx_isolation=REPEATABLE-READ. Session isolation was not supplied or asserted. |
| PRE01-T69 | Verify exact psd_db visibility | BLOCKED | PASS | Owner exact-name metadata query returned zero rows; psd_db not visible to this authenticated account. |
| PRE01-T70 | Verify exact psd_test_db visibility | BLOCKED | PASS | Owner exact-name metadata query returned zero rows; psd_test_db not visible to this authenticated account. |
| PRE01-T71 | Verify metadata visibility limitations documented | PASS | PASS | Account-scoped zero rows preserved. DATABASE() returned NULL. No server-wide nonexistence claim. |
| PRE01-T72 | Verify read-only database operation compliance | PASS | PASS | Owner submitted only SELECT/SHOW metadata results; Codex did not authenticate or issue SQL. |
| PRE01-T74 | Reproduce original direct-command behavior | PASS | PASS | Original reproduction remains valid: Desktop 5.1 original direct query exited 255, Core succeeded. In actual owner Desktop 5.1 the corrected form returned ext with exit 0. |
| PRE01-T75 | Test current invocation-helper behavior | PASS | PASS | Original Desktop 5.1 helper reproduction preserved. Actual owner Desktop verifier successfully reported the expected extension directory with the corrected helper path. |
| PRE01-T76 | Test candidate safe query behavior | PASS | PASS | Actual owner Desktop 5.1 VS Code extension query and verifier ext check succeeded; separately tracked Composer failure does not invalidate extension path evidence. |
| PRE01-T77 | Verify actual integrated-terminal compatibility | BLOCKED | PASS | Actual owner Desktop 5.1 VS Code extension query and verifier ext check succeeded; separately tracked Composer failure does not invalidate extension path evidence. |
| PRE01-T79 | Inspect captured-result validation | PASS | PASS | Original source inspection and verified extension-specific guard still apply; the independently classified Composer false negative does not relax these checks. |
| PRE01-T89 | Successful valid extension output | PASS | PASS | Owner positive extension checks corroborate the original successful-output test. Isolated negative tests remain preserved. |
| PRE01-T91 | Correct activated XAMPP2 selection | PASS | PASS | Owner actual VS Code verifier classified approved XAMPP2 PASS; original Codex regression remains preserved. |
| PRE01-T92 | Intentional unactivated XAMPP1 selection | PASS | PASS | Owner standalone verifier classified intentional XAMPP1 default INFO. |
| PRE01-T99 | Actual verifier execution before correction | PASS | PASS | Original pre-change Codex verifier run remains exit 2 with 0 failures, 1 warning, 3 unverified and 0 blocked. The two owner verifier results are post-change evidence. |
| PRE01-T100 | Actual verifier execution after final disposition | PASS | FAIL | Owner Desktop 5.1 final verifier in both contexts returned exit 1 for Composer. Original Codex Core final exit 2 remains historical. Scoped reproduction confirmed false failure PRE01-F01. |
| PRE01-T110 | Actual verifier integrated-terminal execution | BLOCKED | PASS | Actual VS Code verifier ran and produced an exit 1 summary. Execution evidence acquired; the measured Composer failure is recorded separately in PRE01-T100. |
| PRE01-T119 | Temporary diagnostic cleanup | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No PHP diagnostic file was created; no deletion was needed. |

### Applicable acceptance criterion reconciliation

Each affected criterion is reconciled below. Unlisted criteria retain the original evidence and status. The report-recording criteria can pass while the overall gate remains partial.

| Criterion | Requirement | Original Codex | Consolidated | Reconciled evidence |
|---|---|---|---|---|
| PRE01-AC-021 | Actual integrated-terminal edition recorded. | BLOCKED | PASS | Owner actual VS Code Desktop 5.1.26100.9711, PSD root, automated activation and approved PHP confirmed. |
| PRE01-AC-022 | Actual integrated-terminal version recorded. | BLOCKED | PASS | Owner actual VS Code Desktop 5.1.26100.9711, PSD root, automated activation and approved PHP confirmed. |
| PRE01-AC-023 | Native argument-passing behavior established where applicable. | PASS | PASS | The owner actual Desktop 5.1 query exited 0 with corrected quoting. Original controlled Core 7.7.0 and Desktop 5.1 comparison remains valid. |
| PRE01-AC-025 | Actual PHP command resolution inspected. | PASS | PASS | Owner Get-Command and where selected XAMPP2 first, followed by XAMPP1. |
| PRE01-AC-026 | Approved activated PHP precedence verified. | PASS | PASS | Owner Get-Command and where selected XAMPP2 first, followed by XAMPP1. |
| PRE01-AC-028 | XAMPP1 command entry preservation verified. | PASS | PASS | Owner integrated resolution preserved XAMPP1 after XAMPP2. |
| PRE01-AC-029 | Unactivated comparison behavior verified or explicitly limited. | PASS | PASS | Owner standalone ConsoleHost was unactivated and selected XAMPP1 PHP 8.3.35, with its matching INI and ext query exit 0. |
| PRE01-AC-043 | Actual extension directory established. | PASS | PASS | Expected XAMPP2 ext directory with exit 0 in the actual owner Desktop 5.1 VS Code terminal. |
| PRE01-AC-047 | Required extension availability verified. | PASS | PASS | All 13 required and nine feature extensions loaded in owner verifier evidence. Original negative-path evidence remains separate. |
| PRE01-AC-052 | Composer version established. | PASS | PASS | Owner direct and verbose wrapper runs reported Composer 2.10.3, PHP 8.4.27, native exit 0. |
| PRE01-AC-053 | Composer wrapper PHP association established. | PASS | PASS | Both successful owner wrapper outputs identified the approved XAMPP2 PHP executable and PHP 8.4.27. |
| PRE01-AC-054 | Composer wrapper behavior verified. | PASS | PASS | Owner direct and verbose wrapper exited 0. Original Codex negative wrapper command exited 1. |
| PRE01-AC-065 | Live Apache process identified. | BLOCKED | PASS | Owner CIM found XAMPP2 httpd PIDs 24324 and 23308, parent PIDs 23508 and 24324 respectively. |
| PRE01-AC-066 | Actual Apache process ID recorded. | BLOCKED | PASS | Live Apache PIDs 24324 and 23308, point-in-time owner evidence. |
| PRE01-AC-067 | Actual Apache executable provenance established. | BLOCKED | PASS | Owner CIM mapped both httpd processes to C:\newserver\xampp2\apache\bin\httpd.exe. |
| PRE01-AC-068 | Apache configuration provenance established to required extent. | PARTIAL | PARTIAL | Owner confirmed live executable and sockets. Effective virtual host, effective loaded configuration and loopback-only diagnostic routing remain unverified. |
| PRE01-AC-069 | Apache version established. | PARTIAL | PASS | Owner mapped both httpd PIDs to the installed XAMPP2 Apache binary; its version is 2.4.65 Win64. |
| PRE01-AC-070 | Apache OpenSSL information recorded where available. | PARTIAL | PARTIAL | Installed Apache OpenSSL DLL file version 3.5.1. Live linkage or HTTPS provenance not verified. |
| PRE01-AC-071 | Listening endpoint ownership established. | BLOCKED | PASS | Owner mapped wildcard IPv4 and IPv6 port 80 and 443 listeners to Apache PID 24324. |
| PRE01-AC-072 | Intended local HTTP endpoint established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-073 | Diagnostic safety preconditions evaluated. | PASS | PASS | Owner supplies wildcard listeners but effective loopback-only isolation, proxy topology and directly reachable local endpoint remain unproved. Current Codex loopback TCP probe was denied. |
| PRE01-AC-074 | Effective diagnostic loopback restriction established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-075 | Diagnostic metadata scope minimized. | NOT APPLICABLE | NOT APPLICABLE | No diagnostic payload was exposed. Scope minimization will be verified when a diagnostic is eligible. |
| PRE01-AC-076 | No sensitive diagnostic content introduced. | PASS | PASS | No diagnostic, credentials or sensitive content were introduced. |
| PRE01-AC-077 | Actual web PHP version established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-078 | Actual web PHP SAPI established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-079 | Actual web PHP loaded INI established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-080 | Actual web PHP extension directory established. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-081 | Required web PHP extensions verified. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-082 | Web OPcache status recorded. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-083 | CLI and web runtime comparison completed. | BLOCKED | BLOCKED | Blocked: live diagnostic isolation and directly reachable loopback PHP are not established. Installed binary and CLI data cannot satisfy this criterion. |
| PRE01-AC-084 | Diagnostic file removed. | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No PHP diagnostic file was created; no deletion was needed. |
| PRE01-AC-085 | Diagnostic metadata no longer available. | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No PHP diagnostic file was created; no deletion was needed. |
| PRE01-AC-087 | Live database process identified. | BLOCKED | PASS | Owner CIM found mysqld PID 24264, parent 23508. |
| PRE01-AC-088 | Actual database process ID recorded. | BLOCKED | PASS | Owner CIM found mysqld PID 24264, parent 23508. |
| PRE01-AC-089 | Database executable provenance established. | BLOCKED | PASS | Owner mapped mysqld to C:\newserver\xampp2\mysql\bin\mysqld.exe; authenticated XAMPP2 base/data paths corroborate provenance. |
| PRE01-AC-090 | Database listening endpoint established. | BLOCKED | PASS | Owner mapped :: and 0.0.0.0 port 3306 listeners to PID 24264. |
| PRE01-AC-091 | Authorized authentication method established. | PARTIAL | PASS | Owner supplied read-only query outputs from an existing authenticated phpMyAdmin connection at 127.0.0.1. |
| PRE01-AC-092 | Actual authenticated connection established. | BLOCKED | PASS | Owner supplied read-only query outputs from an existing authenticated phpMyAdmin connection at 127.0.0.1. |
| PRE01-AC-093 | Actual server version established. | BLOCKED | PASS | Authenticated version is 10.11.16-MariaDB; version comment MariaDB Server, port 3306. Hostname was not in the submitted identity query. |
| PRE01-AC-094 | Server base directory established. | BLOCKED | PASS | Authenticated @@basedir was C:/newserver/xampp2/mysql. |
| PRE01-AC-095 | Server data directory established. | BLOCKED | PASS | Authenticated @@datadir was C:\newserver\xampp2\mysql\data\. |
| PRE01-AC-096 | Server character set established. | BLOCKED | PASS | Authenticated global character_set_server=utf8mb4. |
| PRE01-AC-097 | Server collation established. | BLOCKED | PASS | Authenticated global collation_server=utf8mb4_general_ci. |
| PRE01-AC-098 | Default storage engine established. | BLOCKED | PASS | Authenticated global default_storage_engine=InnoDB; SHOW ENGINES marked it DEFAULT. |
| PRE01-AC-099 | InnoDB availability established. | BLOCKED | PASS | SHOW ENGINES reports InnoDB DEFAULT with Transactions, XA and Savepoints YES. Application and foreign-key behavior were not exercised. |
| PRE01-AC-100 | Global SQL mode established. | BLOCKED | PARTIAL | Global SQL mode prefix only was visible. Both strict mode membership flags were 0; exact global string remains unverified. |
| PRE01-AC-101 | Session SQL mode established. | BLOCKED | PARTIAL | Session SQL mode prefix only was visible. Both strict mode membership flags were 0; exact session string remains unverified. |
| PRE01-AC-102 | innodb_file_per_table established. | BLOCKED | PASS | Authenticated global innodb_file_per_table=ON. |
| PRE01-AC-103 | max_allowed_packet established. | BLOCKED | PASS | Authenticated global max_allowed_packet=1048576 bytes (1 MiB). |
| PRE01-AC-104 | lower_case_table_names established. | BLOCKED | PASS | Authenticated global lower_case_table_names=1. |
| PRE01-AC-105 | Relevant timezone metadata established. | BLOCKED | PASS | Global and session time_zone=SYSTEM; system_time_zone=Asia/Dhaka. |
| PRE01-AC-106 | Relevant transaction isolation metadata established. | BLOCKED | PASS | Authenticated global tx_isolation=REPEATABLE-READ. Session isolation was not supplied or asserted. |
| PRE01-AC-107 | Exact psd_db visibility checked. | BLOCKED | PASS | Owner exact-name metadata query returned zero rows; psd_db not visible to this authenticated account. |
| PRE01-AC-108 | Exact psd_test_db visibility checked. | BLOCKED | PASS | Owner exact-name metadata query returned zero rows; psd_test_db not visible to this authenticated account. |
| PRE01-AC-109 | Metadata visibility limitations recorded. | PASS | PASS | Account-scoped zero rows preserved. DATABASE() returned NULL. No server-wide nonexistence claim. |
| PRE01-AC-110 | Client and server versions distinguished. | PASS | PASS | Owner authenticated server 10.11.16-MariaDB separately identified; the binary check measures the client. |
| PRE01-AC-112 | No database credential disclosed. | PASS | PASS | The submitted phpMyAdmin metadata contains no credentials. Codex did not authenticate. |
| PRE01-AC-113 | No database modification performed. | PASS | PASS | Owner submitted only SELECT/SHOW metadata results; Codex did not authenticate or issue SQL. |
| PRE01-AC-117 | Direct-command behavior investigated. | PASS | PASS | Original reproduction remains valid: Desktop 5.1 original direct query exited 255, Core succeeded. In actual owner Desktop 5.1 the corrected form returned ext with exit 0. |
| PRE01-AC-118 | Actual invocation-helper behavior investigated. | PASS | PASS | Original Desktop 5.1 helper reproduction preserved. Actual owner Desktop verifier successfully reported the expected extension directory with the corrected helper path. |
| PRE01-AC-119 | Candidate safe query evaluated. | PASS | PASS | Actual owner Desktop 5.1 VS Code extension query and verifier ext check succeeded; separately tracked Composer failure does not invalidate extension path evidence. |
| PRE01-AC-120 | Applicable shell compatibility established or limited accurately. | PASS | PASS | The owner actual Desktop 5.1 query exited 0 with corrected quoting. Original controlled Core 7.7.0 and Desktop 5.1 comparison remains valid. |
| PRE01-AC-123 | Final ENV-RF01 disposition supported by evidence. | PASS | PASS | Actual owner Desktop 5.1 VS Code extension query and verifier ext check succeeded; separately tracked Composer failure does not invalidate extension path evidence. |
| PRE01-AC-124 | Current captured-result control flow inspected. | PASS | PASS | Original source inspection and verified extension-specific guard still apply; the independently classified Composer false negative does not relax these checks. Original Codex controlled evidence retained. |
| PRE01-AC-125 | Launch failure behavior tested. | PASS | PASS | Controlled Launched=false evidence suppressed all membership output. Original Codex controlled evidence retained. |
| PRE01-AC-126 | Nonzero exit behavior tested. | PASS | PASS | Real PHP valid extension list followed by exit 7 rejected. Original Codex controlled evidence retained. |
| PRE01-AC-127 | Partial-output false-PASS case tested. | PASS | PASS | Real PHP partial ctype output followed by exit 7 rejected. Original Codex controlled evidence retained. |
| PRE01-AC-128 | Error-output false-PASS case tested. | PASS | PASS | Real PHP stdout plus stderr rejected. Original Codex controlled evidence retained. |
| PRE01-AC-129 | Empty-output behavior tested. | PASS | PASS | Real PHP successful empty output rejected. Original Codex controlled evidence retained. |
| PRE01-AC-130 | Malformed-output behavior tested. | PASS | PASS | Malformed punctuation and blank internal line cases rejected. Original Codex controlled evidence retained. |
| PRE01-AC-131 | Missing-extension behavior tested. | PASS | PASS | Executed actual required-membership loop against controlled ctype-only input; curl FAIL counted once. Original Codex controlled evidence retained. |
| PRE01-AC-132 | Valid successful output behavior tested. | PASS | PASS | Owner positive extension checks corroborate the original successful-output test. Isolated negative tests remain preserved. |
| PRE01-AC-133 | Any correction limited to confirmed authorized behavior. | PASS | PASS | Source comparison confined to authorized verifier and three registered findings. Original Codex controlled evidence retained. |
| PRE01-AC-134 | Final ENV-RF02 disposition supported by evidence. | PASS | PASS | Real PHP output admitted names and agreed with installed module list. Original Codex controlled evidence retained. |
| PRE01-AC-136 | Correct activated XAMPP2 status evaluated. | PASS | PASS | Owner actual VS Code verifier classified approved XAMPP2 PASS; original Codex regression remains preserved. |
| PRE01-AC-137 | Intentional unactivated XAMPP1 status evaluated. | PASS | PASS | Owner standalone verifier classified intentional XAMPP1 default INFO. |
| PRE01-AC-144 | Final ENV-RF03 disposition supported by evidence. | PASS | PASS | Actual owner traces corroborated PASS in activated and INFO in unactivated context; original negative branch tests retained. |
| PRE01-AC-145 | Original verifier execution recorded. | PASS | PASS | Original Codex runs and permanent point-in-time restrictions preserved; owner runs are separately recorded. |
| PRE01-AC-146 | Final verifier execution recorded. | PASS | PASS | Owner Desktop 5.1 final verifier in both contexts returned exit 1 for Composer. Original Codex Core final exit 2 remains historical. Scoped reproduction confirmed false failure PRE01-F01. |
| PRE01-AC-147 | Actual integrated-terminal verifier execution recorded. | BLOCKED | PASS | Actual VS Code verifier ran and produced an exit 1 summary. Execution evidence acquired; the measured Composer failure is recorded separately in PRE01-T100. |
| PRE01-AC-159 | Separate PRE-01 evidence coverage explained. | PASS | PASS | Owner auth resolves independent DB evidence. The verifier still reported unverified live DB metadata in both actual owner runs. |
| PRE01-AC-173 | Temporary diagnostic removed. | NOT APPLICABLE | NOT APPLICABLE | Not applicable. No PHP diagnostic file was created; no deletion was needed. |
| PRE01-AC-205 | Remaining owner-assisted evidence clearly identified. | PASS | PASS | Only the Composer correction and retest, proven-safe live web probe, and missing SQL output remain targeted. |
| PRE01-AC-206 | Final readiness classification supported by actual evidence. | PASS | PASS | Consolidated status remains partial with confirmed PRE01-F01 and outstanding mandatory web/SQL evidence. |

### Consolidated totals and handoff

| Register | Pass | Fail | Partial | Blocked | Unverified | Not applicable | Total |
|---|---:|---:|---:|---:|---:|---:|---:|
| Original Codex tests | 87 | 0 | — | 30 | 5 | 3 | 125 |
| Consolidated tests | 110 | 1 | — | 8 | 3 | 3 | 125 |
| Original Codex criteria | 161 | 0 | 4 | 37 | — | 4 | 206 |
| Consolidated criteria | 189 | 0 | 4 | 9 | — | 4 | 206 |

Only the eight authorized governance documents and this existing PRE-01 report changed during reconciliation. The original report is an exact preserved byte prefix. Nine verified recovery copies are retained at C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-reconciliation-rollback-lfdgwgwptxs outside htdocs. All other 139 baseline project files remain byte-identical. File count remains 148, with zero additions, deletions or technical changes. PRE-02 was not executed and still requires separately granted authorization after PRE-01 acceptance. PRE-03 and PSD-010 remain unstarted. DEC-014 remains mandatory and pending; DB-A01–03 remain proposed.

### Complete owner submission

The following is the supplied owner-executed, architect-reviewed record. Subsequent annotations above distinguish proposed findings from confirmed evidence and document the independently reproduced Composer root cause.

### PRE-01 — Consolidated Owner-Assisted Runtime Verification Evidence

#### 1. Submission purpose

The Project Owner has completed the requested runtime evidence collection using:

- Standalone Windows PowerShell.
- The actual activated VS Code integrated PowerShell terminal.
- The existing authenticated phpMyAdmin session.

Incorporate the following evidence into the existing PRE-01 verification process and validation report.

Classify this evidence as **owner-executed and architect-reviewed evidence**, not as commands independently executed by Codex.

Preserve all previous execution records, limitations, failures, and unverified results.

#### 2. Standalone Windows PowerShell evidence

Observed environment:

- PowerShell version: 5.1.26100.9711
- PowerShell edition: Desktop
- Host: ConsoleHost
- CLR version: 4.0.30319.42000
- Environment: Unactivated standalone PowerShell

Observed default PHP:

- Version: 8.3.35
- Executable: `C:\newserver\xampp1\php\php.exe`
- Loaded configuration: `C:\newserver\xampp1\php\php.ini`
- Extension directory: `C:\newserver\xampp1\php\ext`
- Extension directory query exit code: 0

This is consistent with the intentional preservation of XAMPP1 as the default PHP installation outside PSD activation.

Do not modify the global or persistent PATH.

#### 3. Actual VS Code integrated terminal evidence

Automatic activation message:

```text
PSD environment active in this PowerShell process:
PHP 8.4.27 (C:\newserver\xampp2\php\php.exe)

The PATH change is process-local and is inherited
only by child processes.
```

Observed environment:

- PowerShell version: 5.1.26100.9711
- PowerShell edition: Desktop
- Working directory: `C:\newserver\xampp2\htdocs\psd`

Both `Get-Command php -All` and `where.exe php` returned the following executable order:

```text
C:\newserver\xampp2\php\php.exe
C:\newserver\xampp1\php\php.exe
```

Verified runtime:

- PHP version: 8.4.27
- PHP SAPI: CLI
- PHP build: ZTS Visual C++ 2022 x64
- Zend Engine: 4.4.27
- PHP_BINARY: `C:\newserver\xampp2\php\php.exe`
- Loaded php.ini: `C:\newserver\xampp2\php\php.ini`
- Extension directory: `C:\newserver\xampp2\php\ext`
- Extension query exit code: 0

The successful extension query was:

```powershell
php -r "echo ini_get('extension_dir'), PHP_EOL;"
```

#### 4. Composer direct execution evidence

The Project Owner executed:

```powershell
.\scripts\composer.ps1 --version
```

Actual output:

```text
Composer version 2.10.3 2026-08-27 13:34:23
PHP version 8.4.27 (C:\newserver\xampp2\php\php.exe)
Run the "diagnose" command to get more detailed diagnostics output.
Composer exit: 0
```

The Project Owner also executed:

```powershell
.\scripts\composer.ps1 -vvv --version
```

Actual output:

```text
Running 2.10.3 (2026-08-27 13:34:23) with PHP 8.4.27 on Windows NT / 10.0
Composer version 2.10.3 2026-08-27 13:34:23
PHP version 8.4.27 (C:\newserver\xampp2\php\php.exe)
Run the "diagnose" command to get more detailed diagnostics output.
Composer detailed exit: 0
```

Composer direct and verbose version executions succeeded under the approved target PHP.

Do not reinstall or upgrade Composer.

#### 5. Environment Verifier discrepancy

Both owner-executed verifier runs reported:

```text
FAIL Composer under target PHP:
PHP version 8.4.27 (C:\newserver\xampp2\php\php.exe)
```

This contradicts the successful direct Composer wrapper execution.

Register the confirmed discrepancy under the proposed identifier:

**PRE01-F01 — Composer Verification False-Negative Discrepancy**

The root cause has not yet been established.

Perform read-only source inspection and narrowly scoped diagnostic investigation covering:

- Composer output capture.
- Standard output and standard error handling.
- Native command exit-code preservation.
- Multiline output handling.
- Version parsing.
- Windows PowerShell 5.1 compatibility.
- PowerShell 7 compatibility, where available.
- Wrapper invocation and child-process behaviour.
- Correct target PHP executable verification.

Do not assume that standard error output alone indicates a failed Composer execution.

Do not weaken mandatory verification or suppress genuine failures.

If the root cause falls outside the already authorized ENV-RF01–03 correction scope, stop before making the correction and request explicit Project Owner authorization.

#### 6. Original owner verifier execution results

##### Standalone PowerShell

```text
SUMMARY failures=1 warnings=0 unverified=1 blocked=0
Verifier Exit Code: 1
```

Apache and MariaDB process paths were successfully confirmed.

Live database metadata remained unverified by the script.

##### Activated VS Code integrated terminal

```text
SUMMARY failures=1 warnings=0 unverified=3 blocked=0
Verifier Exit Code: 1
```

The script could not confirm Apache or MariaDB process executable paths in this execution context.

Live database metadata remained unverified by the script.

Preserve both original results separately.

Do not retroactively replace either exit code or summary with a successful result based on supplementary evidence.

#### 7. PHP extension evidence

The owner-executed verifier reported the following required extensions as loaded:

- ctype
- curl
- dom
- fileinfo
- filter
- hash
- mbstring
- openssl
- pcre
- PDO
- session
- tokenizer
- xml

The following feature extensions were also reported as loaded:

- zip
- gd
- sodium
- pdo_mysql
- mysqli
- intl
- bcmath
- exif
- pdo_sqlite

OPcache was reported as disabled.

Preserve its existing classification as an optional production optimization rather than a local development blocker.

Positive extension output alone does not establish successful negative-path validation for ENV-RF02.

#### 8. Development tool versions

Owner-executed verification reported:

| Component | Version |
|---|---|
| PHP | 8.4.27 |
| Composer | 2.10.3 |
| Node.js | 24.15.0 |
| npm | 11.12.1 |
| Git | 2.52.0.windows.1 |
| Apache binary | 2.4.65 Win64 |
| MariaDB client | 10.11.16 |

Laravel remains uninstalled according to the verifier output.

Do not interpret binary-version evidence alone as live web-server runtime verification.

#### 9. Actual Apache and MariaDB process identity

The Project Owner executed `Get-CimInstance Win32_Process` in standalone Windows PowerShell.

Observed processes:

| Process | PID | Parent PID | Executable path |
|---|---:|---:|---|
| mysqld.exe | 24264 | 23508 | `C:\newserver\xampp2\mysql\bin\mysqld.exe` |
| httpd.exe | 24324 | 23508 | `C:\newserver\xampp2\apache\bin\httpd.exe` |
| httpd.exe | 23308 | 24324 | `C:\newserver\xampp2\apache\bin\httpd.exe` |

All observed matching processes belong to XAMPP2.

Treat these PIDs as point-in-time observations, not permanent process identifiers.

#### 10. Actual listening ports and ownership

The Project Owner executed `Get-NetTCPConnection -State Listen`, filtered by the observed server process IDs.

Actual results:

| Local address | Port | State | Owning PID |
|---|---:|---|---:|
| :: | 3306 | Listen | 24264 |
| :: | 443 | Listen | 24324 |
| :: | 80 | Listen | 24324 |
| 0.0.0.0 | 3306 | Listen | 24264 |
| 0.0.0.0 | 443 | Listen | 24324 |
| 0.0.0.0 | 80 | Listen | 24324 |

The successful listener query was followed by a harmless interactive PowerShell `else` parsing error caused by submitting the conditional statement in separate blocks.

The listener results were already returned successfully.

Do not classify this interactive command-formatting error as an Apache or MariaDB defect.

#### 11. Network binding observation

Apache and MariaDB were observed listening on wildcard IPv4 and IPv6 addresses.

Proposed finding:

**PRE01-F04 — Wildcard Network Bindings**

Wildcard bindings do not independently prove external or internet accessibility.

Firewall rules, routing, network configuration, authentication and application access controls remain separate considerations.

Record the observation and assign appropriate downstream security review.

Do not modify firewall rules, Apache bindings, MariaDB bindings, or server configuration.

Do not start PRE-02.

#### 12. Authenticated MariaDB server identity

The Project Owner executed the following read-only SQL query in the existing authenticated phpMyAdmin session:

```sql
SELECT
    VERSION() AS server_version,
    @@version_comment AS version_comment,
    @@port AS server_port,
    @@basedir AS base_directory,
    @@datadir AS data_directory;
```

Actual returned values:

```text
server_version: 10.11.16-MariaDB
version_comment: MariaDB Server
server_port: 3306
base_directory: C:/newserver/xampp2/mysql
data_directory: C:\newserver\xampp2\mysql\data\
```

The phpMyAdmin interface identified the server connection as `127.0.0.1`.

This evidence corroborates the observed Windows process executable identity and TCP listener ownership.

Do not claim that Codex independently authenticated to MariaDB.

#### 13. Storage engine verification

The Project Owner executed:

```sql
SHOW ENGINES;
```

Observed InnoDB properties:

- Support: DEFAULT
- Transactions: YES
- XA: YES
- Savepoints: YES

This establishes the availability of the required transactional storage engine.

It does not constitute execution of application-level transaction, foreign-key, concurrency, rollback, or migration tests.

#### 14. Global database runtime configuration

The Project Owner executed:

```sql
SHOW GLOBAL VARIABLES
WHERE Variable_name IN (
    'sql_mode',
    'innodb_file_per_table',
    'max_allowed_packet',
    'lower_case_table_names',
    'character_set_server',
    'collation_server',
    'default_storage_engine',
    'time_zone',
    'system_time_zone',
    'transaction_isolation',
    'tx_isolation',
    'innodb_strict_mode',
    'max_connections',
    'wait_timeout'
);
```

Observed values:

| Variable | Value |
|---|---|
| character_set_server | utf8mb4 |
| collation_server | utf8mb4_general_ci |
| default_storage_engine | InnoDB |
| innodb_file_per_table | ON |
| innodb_strict_mode | ON |
| lower_case_table_names | 1 |
| max_allowed_packet | 1048576 |
| max_connections | 151 |
| system_time_zone | Asia/Dhaka |
| time_zone | SYSTEM |
| tx_isolation | REPEATABLE-READ |
| wait_timeout | 28800 |

The SQL mode string was displayed but truncated by phpMyAdmin.

Do not invent or reconstruct its unseen portion.

#### 15. Session configuration evidence

The Project Owner executed:

```sql
SELECT
    @@SESSION.sql_mode AS session_sql_mode,
    @@SESSION.time_zone AS session_time_zone,
    DATABASE() AS current_database;
```

Observed values:

- Session SQL mode: displayed but truncated.
- Session time zone: SYSTEM.
- Current database: NULL.

The primary SELECT query successfully returned one row.

A separate phpMyAdmin message displayed:

```text
Error: #1046 No database selected
```

Its exact cause was not established.

Preserve this observation without incorrectly classifying the successful metadata query as failed.

#### 16. SQL Strict Mode verification

The Project Owner executed:

```sql
SELECT
    FIND_IN_SET(
        'STRICT_TRANS_TABLES',
        @@GLOBAL.sql_mode
    ) > 0 AS global_strict_trans_tables,

    FIND_IN_SET(
        'STRICT_ALL_TABLES',
        @@GLOBAL.sql_mode
    ) > 0 AS global_strict_all_tables,

    FIND_IN_SET(
        'STRICT_TRANS_TABLES',
        @@SESSION.sql_mode
    ) > 0 AS session_strict_trans_tables,

    FIND_IN_SET(
        'STRICT_ALL_TABLES',
        @@SESSION.sql_mode
    ) > 0 AS session_strict_all_tables;
```

Actual result:

| Check | Value |
|---|---:|
| global_strict_trans_tables | 0 |
| global_strict_all_tables | 0 |
| session_strict_trans_tables | 0 |
| session_strict_all_tables | 0 |

Both tested SQL strict modes are absent from the observed global and session SQL mode settings.

InnoDB strict mode is separately enabled.

Proposed finding:

**PRE01-F02 — SQL Strict Mode Disabled**

Record the data-integrity implications and assign downstream connection-level configuration and validation obligations.

Do not modify the existing MariaDB server configuration.

Evaluate Laravel connection-level strict-mode enforcement during the separately authorized database configuration phase.

#### 17. Full SQL mode evidence limitation

The Project Owner additionally executed:

```sql
SELECT
    @@GLOBAL.sql_mode AS global_sql_mode,
    @@SESSION.sql_mode AS session_sql_mode;
```

Both displayed values began with:

```text
NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTIO...
```

The screenshot truncated the remaining text.

The exact full strings remain unverified.

If the complete strings are mandatory PRE-01 acceptance evidence, request only the missing read-only output from the Project Owner.

Do not unnecessarily repeat completed evidence collection.

#### 18. PSD database visibility verification

The Project Owner executed:

```sql
SELECT SCHEMA_NAME
FROM information_schema.SCHEMATA
WHERE SCHEMA_NAME IN (
    'psd_db',
    'psd_test_db'
);
```

Actual result:

```text
Empty result set — zero rows.
```

Neither planned PSD database was visible to the authenticated account.

This is account-scoped evidence, not unconditional proof of server-wide nonexistence.

Do not create either database.

Do not inspect unrelated application databases.

#### 19. Additional database observations

Register or reconcile the following proposed findings with the existing finding register.

##### PRE01-F03 — Maximum Allowed Packet

Observed value: 1048576 bytes (1 MiB).

Evaluate future bulk operations, import/export, metadata payloads and database capacity requirements.

Do not establish an arbitrary replacement limit or change server settings.

##### PRE01-F05 — Database Time Zone

Observed:

```text
system_time_zone = Asia/Dhaka
global time_zone = SYSTEM
session time_zone = SYSTEM
```

Assign downstream UTC-handling verification for licensing, audit records, scheduled jobs and timestamp persistence.

Do not change the server time zone.

##### PRE01-F06 — Table Name Case Handling

Observed:

```text
lower_case_table_names = 1
```

Preserve lowercase naming conventions and assign Linux/cPanel portability validation.

Do not change this server variable.

All new finding identifiers and severity classifications are proposals. Reconcile them with existing project identifiers and avoid duplicate records.

#### 20. ENV-RF01–03 evidence reconciliation

##### ENV-RF01 — Native argument quoting

The actual Windows PowerShell 5.1 verifier successfully reported the expected extension directory.

Record this as positive runtime evidence.

Review the authorized correction and required compatibility tests before closure.

##### ENV-RF02 — Loaded-extension failure handling

Positive extension verification succeeded.

Require source-level and negative-path evidence proving that launch failure, nonzero exit status, malformed output and partial output cannot produce false-positive extension results.

##### ENV-RF03 — Default PHP classification

Observed standalone verifier result:

```text
INFO Default PHP resolution:
Intentional XAMPP1 default outside PSD activation.
PSD wrappers use XAMPP2.
```

Observed activated verifier result:

```text
PASS Default PHP resolution:
C:\newserver\xampp2\php\php.exe (8.4.27)
```

These outputs support the expected context-sensitive classification.

Complete the authorized validation obligations before formal closure.

#### 21. Remaining Apache web-runtime verification

Reconcile the current PRE-01 evidence with any web-runtime diagnostic already executed by Codex.

If current evidence is incomplete, complete the previously authorized temporary harmless loopback-only diagnostic, subject to all original restrictions.

Verify the applicable live web PHP runtime, loaded configuration, required extensions and relevant server identity.

Do not expose phpinfo output, credentials, environment secrets or sensitive configuration.

Require mandatory diagnostic cleanup and evidence that no diagnostic artifact remains.

Do not modify Apache configuration.

Do not confuse the live web-runtime diagnostic with PRE-02 HTTP exposure testing.

#### 22. Evidence integrity

Preserve:

- Original Codex execution evidence.
- Original owner execution evidence.
- Both failed verifier summaries and exit codes.
- Successful direct Composer executions.
- Actual process paths and listener ownership.
- Authenticated phpMyAdmin metadata.
- SQL query results and their limitations.
- Any subsequent authorized correction and retest evidence.

Distinguish independently executed evidence from owner-assisted evidence.

Do not fabricate missing results.

Do not report the full PRE-01 gate as passed while mandatory acceptance criteria remain unresolved.

#### 23. Change authorization boundary

The existing PRE-01 authorization remains unchanged.

Technical modification is limited to `scripts/verify-environment.ps1` and only to confirmed ENV-RF01–03 defects within the authorized correction policy.

This submission does not authorize correction of a newly discovered independent Composer verification defect.

If additional technical correction is necessary, provide:

- Confirmed root cause.
- Exact affected file and code location.
- Proposed minimal correction.
- Expected behavioural impact.
- Regression and negative test plan.
- Rollback procedure.
- Explicit authorization request.

Preserve XAMPP1, XAMPP2, existing application databases, server configuration, persistent PATH and all protected project files.

#### 24. Required next response

Continue the existing PRE-01 task only within its approved scope.

Return:

1. Owner evidence reconciliation summary.
2. Updated verification matrix.
3. ENV-RF01–03 validation status.
4. Composer discrepancy root-cause investigation.
5. Any additional correction authorization required.
6. Apache web-runtime verification and cleanup status.
7. Database metadata verification status.
8. Remaining mandatory evidence gaps.
9. Updated finding register.
10. Actual PRE-01 acceptance status.

DEC-014 remains mandatory and pending.

DB-A01–03 remain proposed.

Do not start PRE-02, PRE-03, PSD-010 or application implementation.

Do not declare PRE-01 accepted on behalf of the Project Owner.

Stop at the applicable PRE-01 review or authorization boundary.


## Supplemental owner evidence — complete SQL mode verification

The Project Owner executed the read-only recursive CTE in the existing authenticated phpMyAdmin session. This was **owner-executed and architect-reviewed evidence**. The query returned exactly six rows.

| Mode scope | SQL mode |
|---|---|
| GLOBAL | NO_ENGINE_SUBSTITUTION |
| GLOBAL | NO_ZERO_DATE |
| GLOBAL | NO_ZERO_IN_DATE |
| SESSION | NO_ENGINE_SUBSTITUTION |
| SESSION | NO_ZERO_DATE |
| SESSION | NO_ZERO_IN_DATE |

The complete enabled sets are identical. Neither `STRICT_TRANS_TABLES` nor `STRICT_ALL_TABLES` is enabled in either observed scope. The earlier truncated display above remains the historical result. Its evidence limitation is resolved by this submission. This evidence describes membership, independent of the presentation order of the values.

**PRE01-F02 remains OPEN** for downstream data-integrity configuration and validation. The observed absence of SQL strict-mode flags is separate from the prior evidence that InnoDB strict mode is ON. Neither SQL mode scope was changed. No database was created or modified, and Codex issued no SQL.

| Test | Prior consolidated | Current | Evidence |
|---|---|---|---|
| PRE01-T62 | UNVERIFIED | PASS | The three GLOBAL rows supply the complete observed global SQL mode set. |
| PRE01-T63 | UNVERIFIED | PASS | The three SESSION rows supply the complete observed session SQL mode set. |

| Criterion | Prior consolidated | Current | Evidence |
|---|---|---|---|
| PRE01-AC-100 | PARTIAL | PASS | Complete global membership established by the three GLOBAL rows. |
| PRE01-AC-101 | PARTIAL | PASS | Complete session membership established by the three SESSION rows. |

| Register | Pass | Fail | Partial | Blocked | Unverified | Not applicable | Total |
|---|---:|---:|---:|---:|---:|---:|---:|
| Consolidated tests | 112 | 1 | — | 8 | 1 | 3 | 125 |
| Consolidated criteria | 191 | 0 | 2 | 9 | — | 4 | 206 |

**PRE-01 remains PARTIAL — ADDITIONAL VERIFICATION OR CORRECTION REQUIRED.** PRE01-F01 still requires explicit authorization for its Composer-only correction and retest. Actual Apache-served PHP remains blocked until a safe loopback-only diagnostic can be verified. This SQL mode submission did not include the previously omitted hostname or session isolation observations, and makes no claims about them. PRE-01 has not passed or received owner acceptance. PRE-02, PRE-03 and PSD-010 remain unstarted. DEC-014 remains mandatory and pending. DB-A01–03 remain proposed.


## Final corrective execution

### 1. Executive summary

**PRE-01 — COMPOSER CORRECTED — OWNER VERIFICATION PENDING.** Composer-specific focused checks passed in Desktop 5.1 and Core 7.7.0. The full corrected verifier passed Composer in both Core PATH contexts. Actual Desktop full-script and VS Code evidence remains pending. The safe Apache web diagnostic is blocked.

### 2. Task identification

Continuation of PRE-01 Actual Runtime Verification, PSD under XAMPP2. No new roadmap node or phase.

### 3. Explicit owner authorization

The owner accepted the complete SQL evidence and authorized only the minimal PRE01-F01 Composer correction, required cross-shell tests, and the previously authorized diagnostic subject to effective loopback isolation and cleanup.

### 4. Execution scope

Actual runtime checks, focused native capture and controlled result cases, read-only local configuration assessment and authorized documentation append. No independent acceptance is assumed.

### 5. Prohibited operations

No changes to database, SQL mode, application code, dependencies, installed tools, XAMPP, server configuration, Windows hosts, services, firewall, PowerShell policy or persistent PATH. No PRE-02, PRE-03, PSD-010 or DEC-014 execution.

### 6. Governance review

Reviewed the workspace governance baseline, current verifier, prior PRE-01 authorization and authoritative report, setup, status, decisions/issues, roadmap/gates and environment/security/testing rules. Existing file and web safety boundaries govern this execution.

### 7. Initial workspace inventory

Confirmed `C:\newserver\xampp2\htdocs\psd`. Inventoried 148 files, including hidden files. The initial path inventory matches the prior reconciliation and supplemental SQL handoff.

### 8. Authorized modification allowlist

Authorized technical path is `scripts/verify-environment.ps1` for Composer only. Authorized documentation scope is `CHANGELOG.md`, `docs/ENVIRONMENT_SETUP.md`, `docs/PROJECT_STATUS.md`, `docs/DECISION_REGISTER.md`, `docs/KNOWN_ISSUES.md`, `docs/roadmap/README.md`, `docs/roadmap/TASK_REGISTER.md`, `docs/roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md` and the existing PRE-01 report.

### 9. Protected-file inventory

138 files were outside the editing allowlist. The activation script, PHP and Composer wrappers and VS Code settings were read-only. The full initial manifest and comparison are in §41.

### 10. Backup location and verification

Created and SHA-256 verified ten recovery copies at `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-final-rollback-14opoqfl8yh` at 2026-12-07T02:35:56.1139968+06:00 outside Apache document roots and both XAMPP installs. Each preserves the original relative path. Verify the original hash and check for intervening owner edits before restoring any authorized file.

### 11. Historical PRE-01 baseline

Initial: 125 tests with 87 PASS, 30 BLOCKED, 5 UNVERIFIED and 3 not applicable. Initial 206 criteria with 161 PASS, 4 PARTIAL, 37 BLOCKED and 4 not applicable. Owner reconciliation: tests 110 PASS, 1 FAIL, 8 BLOCKED, 3 UNVERIFIED and 3 not applicable; criteria 189 PASS, 4 PARTIAL, 9 BLOCKED and 4 not applicable. SQL supplement: tests 112 PASS, 1 FAIL, 8 BLOCKED, 1 UNVERIFIED and 3 not applicable; criteria 191 PASS, 2 PARTIAL, 9 BLOCKED and 4 not applicable. Baselines were recalculated from the actual registers before modifying the verifier.

### 12. Accepted owner-assisted evidence

Preserved the accepted historical Desktop 5.1.26100.9711 standalone and actual VS Code observations, CLI/toolchain, both owner verifier exit 1 summaries, successful direct Composer wrapper exits 0, process/listener mappings and authenticated MariaDB outputs. This execution did not request repeated collection of already verified values.

### 13. Complete SQL mode evidence preservation

Six accepted owner rows establish three modes in both global and session sets: NO_ENGINE_SUBSTITUTION, NO_ZERO_DATE and NO_ZERO_IN_DATE. SQL strict flags are absent. Original truncated output and T62/T63 and AC-100/101 PASS transitions remain intact. No query repeated.

### 14. PRE01-F01 root cause investigation

The original generic capture merged stderr into the native stream under Stop. Desktop converts normal Composer stderr to a terminating error before the helper reads the native exit code. Core retains exit 0 despite an error record. The approval was limited to the Composer-specific caller.

### 15. Original failure reproduction

Using the original backed-up helper directly with the approved PHP and PHAR, Core 7.7.0 returned Launched=true, ExitCode=0 and HasError=true with all lines. Desktop 5.1 returned Launched=false, ExitCode=null and HasError=true with only the PHP runtime line. Prior separate native capture already established exit 0 and normal stderr. The owner’s original two verifier exits remain 1.

### 16. Correction design

Use Composer-only ProcessStartInfo for the approved explicit PHP/PHAR call, separate asynchronous stdout/stderr readers, native ExitCode, bounded completion and disposal. Pass only if launch and capture succeeded, exit 0, canonical version evidence on stdout and exactly one consistent target PHP version/binary record on stderr. Unexpected stderr is rejected with a sanitized diagnostic.

### 17. Actual technical modifications

Added Invoke-ComposerVersion and Get-ComposerVersionCheck within `scripts/verify-environment.ps1`; replaced only the Composer version call/classification block. No wrappers or shared capture behavior changed.

### 18. Composer capture and classification behavior

Observed stdout: Composer version 2.10.3 plus release timestamp. Observed stderr: PHP version 8.4.27 (XAMPP2 php.exe) and normal diagnose advice. Both current shells observed native 0. Genuine nonzero, missing/invalid/conflicting evidence, stale success, unknown stderr, capture failure and timeout fail closed.

### 19. Windows PowerShell 5.1 compatibility

Desktop executable `C:\WINDOWS\System32\WindowsPowerShell\v1.0\powershell.exe`, 5.1.26100.9711. Parser and extracted functions passed focused positive and negative cases. Focused native calls passed with inherited XAMPP1-first and XAMPP2-first process PATH; the latter is a controlled PATH context. Actual script-file invocations in both attempted contexts were denied by AuthorizationManager. No execution policy change or workaround was used.

### 20. PowerShell 7.x compatibility

Core executable `C:\Program Files\WindowsApps\OpenAI.CodexPrimaryRuntime.v26-1205-35-0_26.1205.35.0_x64__3k8sg7r9htsxt\dependencies\native\powershell\pwsh.exe`, 7.7.0. Full-file and wrapper invocations passed Composer verification with exact target runtime in both PATH contexts. Controlled cases also passed.

### 21. Activated environment verification

Real Core activation selected XAMPP2 and verifier classified it PASS. Composer wrappers exited 0 and the corrected Composer check passed. Repeat execution agreed. Desktop full activation script launch in this context was denied; focused XAMPP2-first native checks passed.

### 22. Unactivated environment verification

Fresh unactivated Core selected XAMPP1 and verifier classified it INFO. Explicit PHP/Composer wrappers stayed on XAMPP2 and exited 0. Desktop unactivated command resolved XAMPP1 and focused Composer checks passed; full-file authorization was denied.

### 23. Actual VS Code integrated terminal verification

No post-correction actual owner VS Code terminal verified. Existing accepted historical VS Code evidence remains separate. See §43.

### 24. Positive Composer regression tests

Actual Core wrapper --version and -vvv --version succeeded in both PATH contexts. Real native separated streams, multiline normal stderr, CRLF, LF, whitespace and repeat cases passed in Core and focused Desktop. See C01–10.

### 25. Negative Composer regression tests

C11 native missing PHAR returned exit 1. C21 missing executable rejected with Launched=false. C28 bounded native invocation timed out and was stopped. Other rejected evidence used isolated captured-result objects. C11–28 passed expected rejection in both shells.

### 26. ENV-RF01–03 regression results

ENV-RF01: both shells accepted the corrected extension directory query and expected INI. ENV-RF02: valid loaded extensions passed and missing executable and valid-looking output with nonzero exit were rejected in both shells. ENV-RF03: real Core activated PASS, unactivated XAMPP1 INFO and focused Desktop equivalents. Shared validator and previous negative evidence preserved.

### 27. Overall verifier exit-code results

| Context | Composer | Failure/warning/unverified/blocked | Verifier exit |
|---|---|---|---|
| Core activated, two actual runs | PASS | 0/0/3/0 | 2 |
| Core unactivated, actual | PASS | 0/0/3/0 | 2 |
| Desktop standalone, both full-file attempts | No verifier output | AuthorizationManager denied launch | No verifier result |
| Owner actual VS Code, post-correction | Pending | Pending | Pending |

The exit 0/1/2 decision is unchanged. Previous controlled contract tests remain evidence. The three Core unverified entries are the two process-identity checks and live SQL metadata inside the verifier.

### 28. Apache process and listener evidence

Historical owner XAMPP2 Apache PIDs 24324 and 23308, Apache 24324 owning IPv4/IPv6 wildcard ports 80 and 443, and MariaDB PID 24264 owning wildcard 3306 remain accepted point-in-time evidence. Current web PHP cannot be inferred from these observations.

### 29. Apache effective isolation assessment

Proposed PSD-local path would be served under htdocs at 127.0.0.1/psd/. On-disk main htdocs grants all, SSL uses the same htdocs, inherited HTTP/HTTPS and potential alternate routes exist, and there is no observed PSD-specific local rule. The PHP handler is configured. AJP maps /examples, and phpMyAdmin has a scoped local rule distinct from PSD. Owner sockets are IPv4/IPv6 wildcard. Direct probe to 127.0.0.1:80 returned a socket permissions error. Active routing and effective peer-based serving isolation were not proved. **BLOCKED — EFFECTIVE LOOPBACK-ONLY ACCESS COULD NOT BE ESTABLISHED.**

### 30. Existing authenticated interface alternative assessment

The on-disk XAMPP config maps /phpmyadmin to its own alias with a Require local rule. The supplied existing authenticated session proves database metadata. It contained no trustworthy web PHP version/SAPI/loaded INI/module inventory for the required runtime checks. The session was not accessed by Codex. Existing owner interface evidence can establish only the fields already shown and attributable to the live PHP backend.

### 31. Web PHP runtime verification

Actual Apache-served version, SAPI, loaded INI, extension directory and required extensions remain unverified. CLI observations remain valid and separate. W08–12 and FC069–72 retain incomplete status.

### 32. Diagnostic creation and cleanup evidence, if applicable

No PHP diagnostic, path, access token, HTTP response or temporary file was created. Filesystem and URL cleanup were not applicable. The safe no-creation gate was enforced.

### 33. Database evidence preservation

Accepted authenticated MariaDB identity, configuration, storage-engine and account-scoped visibility findings remain preserved. No SQL queries or database operations occurred in this correction.

### 34. PRE01-F01 current finding status

**PRE01-F01 — CORRECTED — VERIFICATION PENDING.** Code correction and dual-shell focused regressions succeeded. Full corrected Core verified twice activated and once unactivated. Owner Desktop full-file activated/unactivated and actual VS Code runs remain mandatory.

### 35. PRE01-F02–06 downstream finding status

PRE01-F02 SQL strictness, F03 packet limit, F04 wildcard listeners, F05 time zone and F06 table-name case handling all remain open and assigned for downstream review. No setting, risk acceptance or policy changed.

### 36. Original test-register reconciliation

| ID | Previous consolidated status | Current status | Evidence and remaining need |
|---|---|---|---|
| PRE01-T38 | UNVERIFIED | UNVERIFIED | Live effective Apache configuration not proven by on-disk rules and historical process path. |
| PRE01-T41 | BLOCKED | BLOCKED | General htdocs grant and socket restriction prevent proving serving-boundary isolation. |
| PRE01-T42 | BLOCKED | BLOCKED | No loopback-only restriction established for the proposed PSD location. |
| PRE01-T43 | BLOCKED | BLOCKED | No Apache response identifying actual web PHP version. |
| PRE01-T44 | BLOCKED | BLOCKED | No Apache response identifying actual SAPI. |
| PRE01-T45 | BLOCKED | BLOCKED | No response verifying loaded web INI. |
| PRE01-T46 | BLOCKED | BLOCKED | No response verifying web extension directory. |
| PRE01-T47 | BLOCKED | BLOCKED | No response verifying required web extensions. |
| PRE01-T48 | BLOCKED | BLOCKED | No current web results for CLI/web comparison. |
| PRE01-T49 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic existed to remove. |
| PRE01-T50 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic URL existed to retest. |
| PRE01-T100 | FAIL | PASS | Current full Core verifier actually ran in both contexts and repeated activated run. Composer passed; historical owner failures preserved. Corrected Desktop/VS Code follow-up is tracked separately in C29/C30/C45. |
| PRE01-T119 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic cleanup applicable. |

All previously passing test rows retain their dispositions. Actual corrected Core runs supersede the consolidated T100 failure while the owner failure remains historical and the supplemental Desktop cases remain blocked.

### 37. Original acceptance-register reconciliation

| ID | Previous consolidated status | Current status | Evidence and remaining need |
|---|---|---|---|
| PRE01-AC-068 | PARTIAL | PARTIAL | On-disk configuration inspected; effective live vhost and access control remain unverified. |
| PRE01-AC-070 | PARTIAL | PARTIAL | Installed DLL evidence unchanged; live OpenSSL association missing. |
| PRE01-AC-072 | BLOCKED | BLOCKED | Actual intended loopback HTTP endpoint inaccessible in this context. |
| PRE01-AC-074 | BLOCKED | BLOCKED | Serving-boundary isolation remains unproven. |
| PRE01-AC-075 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic payload was created. |
| PRE01-AC-077 | BLOCKED | BLOCKED | Web PHP version unverified. |
| PRE01-AC-078 | BLOCKED | BLOCKED | Web PHP SAPI unverified. |
| PRE01-AC-079 | BLOCKED | BLOCKED | Web PHP INI unverified. |
| PRE01-AC-080 | BLOCKED | BLOCKED | Web PHP extension directory unverified. |
| PRE01-AC-081 | BLOCKED | BLOCKED | Web extensions unverified. |
| PRE01-AC-082 | BLOCKED | BLOCKED | Web OPcache unverified. |
| PRE01-AC-083 | BLOCKED | BLOCKED | CLI/web comparison awaits web evidence. |
| PRE01-AC-084 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic file to remove. |
| PRE01-AC-085 | NOT APPLICABLE | NOT APPLICABLE | No diagnostic metadata URL to check. |
| PRE01-AC-173 | NOT APPLICABLE | NOT APPLICABLE | No temporary diagnostic created. |

All previously passing criteria retain their dispositions. No original acceptance criterion status changed during this corrective execution.

### 38. Supplemental corrective test register

| Test | Objective | Expected | Method and context | Actual evidence | Status |
|---|---|---|---|---|---|
| PRE01-C01 | Actual Composer wrapper, normal version command | PASS | Actual wrapper | Actual Core wrapper --version returned approved PHP, Composer 2.10.3 and exit 0. | PASS |
| PRE01-C02 | Actual Composer wrapper, verbose version command | PASS | Actual wrapper | Actual Core wrapper -vvv --version returned approved PHP, Composer 2.10.3 and exit 0. | PASS |
| PRE01-C03 | Valid version and target runtime, exit 0 | PASS | Actual native invocation in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C04 | Valid output with normal stderr, exit 0 | PASS | Actual native invocation in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C05 | Valid multiline output | PASS | Controlled result in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C06 | Valid output with CRLF line endings | PASS | Controlled result in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C07 | Valid output with LF line endings | PASS | Controlled result in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C08 | Valid output with harmless surrounding whitespace | PASS | Controlled result in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C09 | Version evidence and runtime evidence on their actual expected streams | PASS | Actual native invocation in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C10 | Repeated successful execution | PASS | Actual native invocation in both shells | Core and Desktop focused: PASS native=0 launch=True complete=True Composer 2.10.3; PHP 8.4.27 (C:\newserver\xampp2\php\php.exe) | PASS |
| PRE01-C11 | Nonzero exit with no valid output | FAIL | Actual native invocation in both shells | Core and Desktop focused: FAIL native=1 launch=True complete=True Composer version query did not return exit 0 (exit 1). | PASS |
| PRE01-C12 | Nonzero exit with valid-looking version output | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=7 launch=True complete=True Composer version query did not return exit 0 (exit 7). | PASS |
| PRE01-C13 | Nonzero exit with valid-looking runtime output | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=7 launch=True complete=True Composer version query did not return exit 0 (exit 7). | PASS |
| PRE01-C14 | Exit 0 with empty stdout and stderr | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report a valid version on stdout. | PASS |
| PRE01-C15 | Exit 0 with missing Composer version | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report a valid version on stdout. | PASS |
| PRE01-C16 | Exit 0 with malformed Composer version | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report a valid version on stdout. | PASS |
| PRE01-C17 | Exit 0 with missing mandatory runtime evidence | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report unambiguous evidence of the approved PHP version and executable. | PASS |
| PRE01-C18 | Wrong PHP executable evidence | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report unambiguous evidence of the approved PHP version and executable. | PASS |
| PRE01-C19 | Wrong PHP version evidence | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report unambiguous evidence of the approved PHP version and executable. | PASS |
| PRE01-C20 | Conflicting runtime evidence | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report unambiguous evidence of the approved PHP version and executable. | PASS |
| PRE01-C21 | Process-launch failure | FAIL | Actual native invocation in both shells | Core and Desktop focused: FAIL native= launch=False complete=False Target PHP could not launch the Composer version query. | PASS |
| PRE01-C22 | Output capture failure | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer version evidence could not be captured: Controlled reader failure | PASS |
| PRE01-C23 | Unexpected terminating invocation error | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native= launch=False complete=False Target PHP could not launch the Composer version query. | PASS |
| PRE01-C24 | Stale previous successful exit code | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=False complete=False Target PHP could not launch the Composer version query. | PASS |
| PRE01-C25 | Stale previous valid version output | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=7 launch=True complete=True Composer version query did not return exit 0 (exit 7). | PASS |
| PRE01-C26 | Error message containing version-like text | FAIL | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer did not report a valid version on stdout. | PASS |
| PRE01-C27 | Exit 0 with evidence of a genuine runtime error | Not PASS | Controlled result in both shells | Core and Desktop focused: FAIL native=0 launch=True complete=True Composer emitted unexpected diagnostics; inspect the direct version output. | PASS |
| PRE01-C28 | Incomplete or timed-out invocation, where safely testable | Not PASS | Actual native invocation in both shells | Core and Desktop focused: FAIL native= launch=True complete=False Composer version evidence could not be captured: Composer version query timed out. | PASS |
| PRE01-C29 | Windows PowerShell 5.1 | Activated PSD | Actual or attempted invocation and focused regression | Desktop 5.1 AuthorizationManager denied activation and full-file launch. | BLOCKED |
| PRE01-C30 | Windows PowerShell 5.1 | Unactivated | Actual or attempted invocation and focused regression | Desktop 5.1 AuthorizationManager denied wrapper and verifier file launch; default XAMPP1 resolved. | BLOCKED |
| PRE01-C31 | PowerShell 7.x | Activated PSD | Actual or attempted invocation and focused regression | Core actual activated: XAMPP2, wrapper exits 0, Composer PASS, summary 0/0/3/0, exit 2. | PASS |
| PRE01-C32 | PowerShell 7.x | Unactivated | Actual or attempted invocation and focused regression | Core actual unactivated: XAMPP1 default, wrapper exits 0 under XAMPP2, Composer PASS, summary 0/0/3/0, exit 2. | PASS |
| PRE01-C33 | Activated PHP resolution | XAMPP2 | Actual or attempted invocation and focused regression | Activated Core command resolution selected XAMPP2. | PASS |
| PRE01-C34 | Unactivated default PHP resolution | Existing intentional default preserved | Actual or attempted invocation and focused regression | Fresh unactivated Core retained XAMPP1. | PASS |
| PRE01-C35 | Explicit PHP wrapper | XAMPP2 | Actual or attempted invocation and focused regression | PHP wrapper emitted XAMPP2 PHP_BINARY and exit 0 in both Core contexts. | PASS |
| PRE01-C36 | Explicit Composer wrapper | XAMPP2 | Actual or attempted invocation and focused regression | Composer wrapper identified XAMPP2 PHP 8.4.27 and exit 0. | PASS |
| PRE01-C37 | Loaded CLI php.ini | Expected XAMPP2 path | Actual or attempted invocation and focused regression | Full Core and focused Desktop verified actual XAMPP2 INI. | PASS |
| PRE01-C38 | Extension directory query | Expected path and successful execution | Actual or attempted invocation and focused regression | Full Core and focused Desktop verified the approved extension directory. | PASS |
| PRE01-C39 | Loaded-extension success handling | Correct classification | Actual or attempted invocation and focused regression | Core and Desktop verified successful extension capture and membership. | PASS |
| PRE01-C40 | Loaded-extension launch failure | Not PASS | Actual or attempted invocation and focused regression | Both focused shells rejected a missing executable. | PASS |
| PRE01-C41 | Loaded-extension nonzero exit | Not PASS | Actual or attempted invocation and focused regression | Both focused shells rejected ctype output with native exit 7. | PASS |
| PRE01-C42 | Default PHP classification in activated shell | Existing approved behavior | Actual or attempted invocation and focused regression | Full Core and focused Desktop XAMPP2-first checks gave PASS. | PASS |
| PRE01-C43 | Default PHP classification in unactivated shell | Existing approved behavior | Actual or attempted invocation and focused regression | Full Core and focused Desktop unactivated checks gave XAMPP1 INFO. | PASS |
| PRE01-C44 | Repeated verifier execution | Consistent classification | Actual or attempted invocation and focused regression | Repeated activated Core verifier: Composer PASS and exit 2, summary 0/0/3/0. | PASS |
| PRE01-C45 | Actual VS Code integrated terminal | Correct Composer classification | Actual or attempted invocation and focused regression | No post-correction actual owner VS Code terminal available. | BLOCKED |
| PRE01-C46 | Protected wrapper integrity | Byte-identical | Final integrity comparison | Explicit PHP and Composer wrapper SHA-256 matched. | PASS |
| PRE01-C47 | Persistent PATH integrity | Unchanged | Final integrity comparison | User and Machine PATH SHA-256 matched. | PASS |
| PRE01-C48 | Temporary fixture cleanup | Complete | Final integrity comparison | No disposable test files; timeout child stopped, process handles disposed, no web diagnostic created. | PASS |
| PRE01-W01 | Existing Apache process evidence reconciliation | Correct provenance | Owner/historical evidence, local config or bounded socket | Owner CIM preserved XAMPP2 httpd.exe for PIDs 24324 and 23308. | PASS |
| PRE01-W02 | Existing listener evidence reconciliation | Correct provenance | Owner/historical evidence, local config or bounded socket | Historical owner wildcard TCP 80/443 maps to Apache PID 24324. | PASS |
| PRE01-W03 | Read-only access-control inspection | Evidence recorded | Owner/historical evidence, local config or bounded socket | On-disk root grants, SSL interception scope, PHP handler and aliases inspected. | PASS |
| PRE01-W04 | Alternative route assessment | Evidence recorded | Owner/historical evidence, local config or bounded socket | General htdocs and SSL routes, local-only phpMyAdmin alias and AJP route assessed. | PASS |
| PRE01-W05 | Effective loopback isolation decision | PASS or BLOCKED | Owner/historical evidence, local config or bounded socket | Isolation unproven: wildcard, general htdocs grant, direct loopback denied. | BLOCKED |
| PRE01-W06 | Existing authenticated interface alternative assessment | Evidence recorded | Owner/historical evidence, local config or bounded socket | Existing phpMyAdmin alternative assessed. Prior authenticated evidence gives DB data only and no current web PHP metadata. | PASS |
| PRE01-W07 | Temporary diagnostic creation safety | Only after gate PASS | Owner/historical evidence, local config or bounded socket | No diagnostic created after safety gate blocked. | PASS |
| PRE01-W08 | Actual web PHP version | Verified or BLOCKED | Owner/historical evidence, local config or bounded socket | No actual web PHP version result. | BLOCKED |
| PRE01-W09 | Actual web PHP SAPI | Verified or BLOCKED | Owner/historical evidence, local config or bounded socket | No actual web SAPI result. | BLOCKED |
| PRE01-W10 | Actual loaded web php.ini | Verified or BLOCKED | Owner/historical evidence, local config or bounded socket | No actual web INI result. | BLOCKED |
| PRE01-W11 | Actual web extension availability | Verified or BLOCKED | Owner/historical evidence, local config or bounded socket | No actual web extensions result. | BLOCKED |
| PRE01-W12 | CLI/web runtime comparison | Recorded | Owner/historical evidence, local config or bounded socket | CLI established; web comparison awaits live evidence. | BLOCKED |
| PRE01-W13 | Diagnostic filesystem cleanup | Verified if created | Owner/historical evidence, local config or bounded socket | No file existed to remove. | NOT APPLICABLE |
| PRE01-W14 | Diagnostic URL cleanup | Verified where applicable | Owner/historical evidence, local config or bounded socket | No diagnostic URL existed to retest. | NOT APPLICABLE |
| PRE01-W15 | No server configuration modification | Verified | Owner/historical evidence, local config or bounded socket | Selected server configuration hashes match. | PASS |
| PRE01-W16 | No unsafe diagnostic exposure | Supported by evidence | Owner/historical evidence, local config or bounded socket | No artifact or token created or served. | PASS |

### 39. Supplemental acceptance register

| Criterion | Requirement | Status | Specific evidence |
|---|---|---|---|
| PRE01-FC-001 | Correct workspace identified | PASS | Exact workspace root confirmed. |
| PRE01-FC-002 | Explicit owner authorization recorded | PASS | Explicit owner scope recorded. |
| PRE01-FC-003 | Governance documents reviewed | PASS | Governance records and applicable standards reviewed. |
| PRE01-FC-004 | Original PRE-01 scope preserved | PASS | PRE-01 scope retained. |
| PRE01-FC-005 | Exact technical modification boundary established | PASS | Only Composer-specific verifier behavior eligible. |
| PRE01-FC-006 | Exact documentation allowlist established | PASS | Nine PRE-01 documentation paths listed. |
| PRE01-FC-007 | Original test baseline reconciled | PASS | Historical 125-test rollup verified. |
| PRE01-FC-008 | Original acceptance baseline reconciled | PASS | Historical 206-criterion rollup verified. |
| PRE01-FC-009 | Historical evidence preserved | PASS | Original report byte prefix preserved. |
| PRE01-FC-010 | No unauthorized development phase initiated | PASS | No later task began. |
| PRE01-FC-011 | Initial workspace inventory recorded | PASS | 148 files enumerated. |
| PRE01-FC-012 | Initial SHA-256 manifest recorded | PASS | Full path, byte size and SHA-256 manifest included. |
| PRE01-FC-013 | Authorized mutable files identified | PASS | One technical and nine authorized documentation paths identified. |
| PRE01-FC-014 | Protected files identified | PASS | 138 protected baseline files enumerated. |
| PRE01-FC-015 | Byte-preserving backups created | PASS | Ten byte-preserving recovery copies made. |
| PRE01-FC-016 | Backup hashes verified | PASS | Ten recovery hashes matched. |
| PRE01-FC-017 | Backups stored outside the document root | PASS | Recovery directory outside both document-root trees. |
| PRE01-FC-018 | Restoration procedure documented | PASS | Restore exact authorized bytes, verify hashes, preserve concurrent edits. |
| PRE01-FC-019 | Persistent PATH before-state recorded | PASS | User and Machine baseline hashes recorded. |
| PRE01-FC-020 | Selected external protected-file before-state recorded | PASS | Nine selected files per XAMPP plus Windows hosts hashed. |
| PRE01-FC-021 | PRE01-F01 source location identified | PASS | Original helper and Composer call located. |
| PRE01-FC-022 | Root cause independently reproduced or accurately evidence-qualified | PASS | Original Desktop exit loss reproduced from backup helper. |
| PRE01-FC-023 | Minimal Composer-specific correction implemented | PASS | New helper and changed callsite limited to Composer. |
| PRE01-FC-024 | Native process-launch status captured | PASS | C03 launch=true; C21 launch=false. |
| PRE01-FC-025 | Actual native exit code preserved | PASS | C03 native 0; C11 native 1. |
| PRE01-FC-026 | Standard output captured reliably | PASS | C09 captured canonical stdout. |
| PRE01-FC-027 | Standard error captured separately | PASS | C09 captured normal stderr separately. |
| PRE01-FC-028 | Normal diagnostic stderr handled correctly | PASS | C04 accepted valid native success with stderr. |
| PRE01-FC-029 | Genuine nonzero execution rejected | PASS | C11–13 rejected nonzero exits. |
| PRE01-FC-030 | Mandatory Composer version evidence validated | PASS | C03 validates Composer version. |
| PRE01-FC-031 | Target PHP runtime evidence validated | PASS | C03 validates approved PHP provenance. |
| PRE01-FC-032 | Missing version evidence rejected | PASS | C15 rejected missing version. |
| PRE01-FC-033 | Malformed version evidence rejected | PASS | C16/C26 rejected malformed or embedded lines. |
| PRE01-FC-034 | Incorrect PHP executable rejected | PASS | C18 rejected wrong executable. |
| PRE01-FC-035 | Incorrect PHP version rejected | PASS | C19 rejected wrong PHP version. |
| PRE01-FC-036 | Process-launch failure rejected | PASS | C21 rejected missing executable. |
| PRE01-FC-037 | Stale exit status cannot produce false PASS | PASS | C24 rejected stale exit 0. |
| PRE01-FC-038 | Stale output cannot produce false PASS | PASS | C25 rejected stale version with nonzero exit. |
| PRE01-FC-039 | Capture failures handled safely | PASS | C22/C28 rejected failed capture and timeout. |
| PRE01-FC-040 | No unrelated technical behavior changed | PASS | Only Composer-specific diff hunks. |
| PRE01-FC-041 | Windows PowerShell 5.1 activated execution verified | BLOCKED | C29 Desktop full-file authorization denied. |
| PRE01-FC-042 | Windows PowerShell 5.1 unactivated execution verified | BLOCKED | C30 Desktop full-file authorization denied. |
| PRE01-FC-043 | PowerShell 7.x activated execution verified | PASS | C31 full activated Core Composer PASS. |
| PRE01-FC-044 | PowerShell 7.x unactivated execution verified | PASS | C32 full unactivated Core Composer PASS. |
| PRE01-FC-045 | Actual VS Code integrated terminal evidence obtained | BLOCKED | C45 owner actual integrated terminal still required. |
| PRE01-FC-046 | Direct Composer version execution succeeds | PASS | C01 wrapper version exit 0. |
| PRE01-FC-047 | Direct verbose Composer execution succeeds | PASS | C02 wrapper verbose exit 0. |
| PRE01-FC-048 | Corrected verifier classifies valid Composer execution correctly | PASS | C03–10/C31–32 show accepted valid output. |
| PRE01-FC-049 | Mandatory positive regression cases evaluated | PASS | C01–10 individually exercised. |
| PRE01-FC-050 | Mandatory negative regression cases evaluated | PASS | C11–28 individually exercised. |
| PRE01-FC-051 | ENV-RF01 regression checks completed | PASS | C37/C38 retain path validation. |
| PRE01-FC-052 | ENV-RF02 regression checks completed | PASS | C39–41 preserve extension result gates. |
| PRE01-FC-053 | ENV-RF03 regression checks completed | PASS | C42/C43 preserve PHP status semantics. |
| PRE01-FC-054 | Existing PHP wrapper behavior preserved | PASS | C35 real PHP wrapper and hash. |
| PRE01-FC-055 | Existing Composer wrapper behavior preserved | PASS | C01–02/C36 wrapper behavior and hash. |
| PRE01-FC-056 | Intentional unactivated XAMPP1 default preserved | PASS | C34/C43 preserve default XAMPP1. |
| PRE01-FC-057 | Activated XAMPP2 resolution preserved | PASS | C33/C42 preserve activated XAMPP2. |
| PRE01-FC-058 | Verifier exit-code contract preserved | PASS | Unchanged exit branches and real Core exit 2. |
| PRE01-FC-059 | Original failed execution evidence retained | PASS | Both original owner failed summaries remain byte-preserved. |
| PRE01-FC-060 | PRE01-F01 current status accurately assigned | PASS | Owner accepted PRE01-F01 as corrected, independently source reviewed and runtime verified; formal disposition synchronized in this continuation. |
| PRE01-FC-061 | Existing Apache process evidence preserved | PASS | W01 retains owner process provenance. |
| PRE01-FC-062 | Existing Apache listener evidence preserved | PASS | W02 retains owner listener ownership. |
| PRE01-FC-063 | Applicable existing access-control configuration assessed | PASS | W03 scoped serving configuration assessed. |
| PRE01-FC-064 | Alternative diagnostic routes assessed | PASS | W04 compared htdocs, SSL and aliases. |
| PRE01-FC-065 | Effective loopback-only isolation decision documented | PASS | W05 records failed safety gate and socket restriction. |
| PRE01-FC-066 | No diagnostic created without sufficient isolation evidence | PASS | W07 diagnostic withheld. |
| PRE01-FC-067 | Existing authenticated interface alternative assessed | PASS | W06 existing interface and available evidence assessed. |
| PRE01-FC-068 | Diagnostic output restricted to permitted metadata, if used | NOT APPLICABLE | No payload used. |
| PRE01-FC-069 | Actual Apache-served PHP version verified | BLOCKED | W08 live PHP version blocked. |
| PRE01-FC-070 | Actual web PHP SAPI verified | BLOCKED | W09 live SAPI blocked. |
| PRE01-FC-071 | Actual loaded web php.ini verified | BLOCKED | W10 live INI blocked. |
| PRE01-FC-072 | Required web PHP extension availability verified | BLOCKED | W11 live extensions blocked. |
| PRE01-FC-073 | CLI and web runtime evidence distinguished | PASS | CLI results distinct from absent web evidence. |
| PRE01-FC-074 | Diagnostic execution evidence recorded, if used | NOT APPLICABLE | No diagnostic executed. |
| PRE01-FC-075 | Diagnostic filesystem cleanup verified, if created | NOT APPLICABLE | No diagnostic file to remove. |
| PRE01-FC-076 | Diagnostic URL cleanup verified where applicable | NOT APPLICABLE | No diagnostic URL to check. |
| PRE01-FC-077 | No unauthorized server configuration change | PASS | W15 relevant config hashes unchanged. |
| PRE01-FC-078 | No unauthorized firewall change | PASS | No firewall changes performed. |
| PRE01-FC-079 | Remaining web-runtime limitations accurately recorded | PASS | Known web proof gaps recorded. |
| PRE01-FC-080 | Safe alternative proposed if mandatory verification remains blocked | PASS | Proposed existing owner local interface or separately authorized serving-boundary isolation. |
| PRE01-FC-081 | Accepted complete SQL mode evidence preserved | PASS | Owner six-row SQL mode evidence accepted and preserved. |
| PRE01-FC-082 | PRE01-T62 and T63 status transitions preserved | PASS | T62/T63 PASS transitions retained. |
| PRE01-FC-083 | PRE01-AC-100 and AC-101 status transitions preserved | PASS | AC-100/101 PASS transitions retained. |
| PRE01-FC-084 | PRE01-F02 remains correctly tracked | PASS | F02 remains open downstream. |
| PRE01-FC-085 | PRE01-F03 remains correctly tracked | PASS | F03 remains open downstream. |
| PRE01-FC-086 | PRE01-F04 remains correctly tracked | PASS | F04 remains open downstream. |
| PRE01-FC-087 | PRE01-F05 remains correctly tracked | PASS | F05 remains open downstream. |
| PRE01-FC-088 | PRE01-F06 remains correctly tracked | PASS | F06 remains open downstream. |
| PRE01-FC-089 | No database creation or modification occurred | PASS | No database change or connection occurred. |
| PRE01-FC-090 | No SQL mode or database configuration change occurred | PASS | No SQL mode or database config changed. |
| PRE01-FC-091 | Original test register reconciled individually | PASS | Non-PASS original test rows and T100 reviewed individually. |
| PRE01-FC-092 | Original acceptance register reconciled individually | PASS | Non-PASS original criteria reviewed individually. |
| PRE01-FC-093 | Supplemental test register completed with actual statuses | PASS | All 64 supplemental cases recorded. |
| PRE01-FC-094 | Supplemental acceptance register completed with actual statuses | PASS | All 100 supplemental criteria recorded. |
| PRE01-FC-095 | All protected project-file hashes compared | PASS | 138 protected hashes compared. |
| PRE01-FC-096 | Selected external configuration and persistent PATH integrity verified | PASS | External hashes and persistent PATH compared. |
| PRE01-FC-097 | Temporary fixtures and diagnostic artifacts cleaned up | PASS | No files or diagnostic artifacts remain; timeout cleanup exercised. |
| PRE01-FC-098 | Authorized documentation synchronized | PASS | Eight authorized governance documents and existing report updated. |
| PRE01-FC-099 | Readiness gate accurately classified | PASS | Owner verification and web safety blockers reflected. |
| PRE01-FC-100 | Execution stopped at the PRE-01 independent review boundary | PASS | Stopped at PRE-01 review boundary. |

### 40. Technical diff and scope compliance

Diff review shows only the two Composer helper functions and one Composer callsite replacement. Generic capture, other callsites, PHP/extension validators, default-PHP semantics and exit contract are preserved. Eight governance documents were synchronized and the existing report was appended.

### 41. Final SHA-256 integrity comparison

148 initial and final files. Ten authorized existing paths changed, including this append. 138 protected files matched. Zero additions, deletions or unauthorized changes. Fresh Process, User and Machine PATH hashes matched before and after (`C79F0DA478E56CF8BE82AD561291B85BD6684514F66710D0F9BC73D6EC2BF149`, `E8616CB0C8BDD0B4BFF9729FA617F08DF282EDBACC504C13AEACCA260CF16055`, `6C724BEC6D2B25689DA7DE77EFA205F8E70E13B4AB28A1F04219336B88FA31C2`). Execution policy matched. Nine selected files per XAMPP and Windows hosts matched. The modified verifier hash is `B776C99DE97FD625F241B3BB8DFBD10C14ADAA84B4FD8679F112BC8F9A98340E`.

| Selected path | Before and after SHA-256 |
|---|---|
| `C:/newserver/xampp1/apache/bin/httpd.exe` | `7BD994AE100F079C7C2E36414EC40C059B38D440F0C48E89C0946896C8B0AEEA` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-vhosts.conf` | `EE7665372F19F36E768F24B028CDECBC8D86C69AE79F96281D771CF58AB508B4` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-xampp.conf` | `43092484C1B57D38C36A18AECEE0A5BC2DA34A0745008B8BCCDAA3A617B686E0` |
| `C:/newserver/xampp1/apache/conf/httpd.conf` | `D12C5BEC106D066191C7DC12CFB53FEDF5B02E7ECD2D2828BD528E78A38FA9B3` |
| `C:/newserver/xampp1/mysql/bin/my.ini` | `08494D6959F4D5CFBAA70754D0315F7F95BFD060E77512E5057BAE8B15D7DE02` |
| `C:/newserver/xampp1/mysql/bin/mysql.exe` | `A60D3CBC24984E3C1C5DEE3726ABC685EC6FFF58BCE3FBD763F9261C652FB73D` |
| `C:/newserver/xampp1/mysql/bin/mysqld.exe` | `EE6380DB7277E0A4EBE0FF255EDD846EB3B4EE604804CF5DB3BDDE1BE44B7E8A` |
| `C:/newserver/xampp1/php/php.exe` | `5C4299B797C300801081A1DA3E902023F5B7E4C33E638009BFAEFC863B736866` |
| `C:/newserver/xampp1/php/php.ini` | `0EE3359E19D383A71EBB834288EA06732ACBD3C7B7C0D7CF960B7520228C783D` |
| `C:/newserver/xampp2/apache/bin/httpd.exe` | `24D8F83023ECB36A9917C31BB74DF309B2E3643FC65CB35324CA90AF1417D696` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-vhosts.conf` | `051E17AD3225001C77494AA88DFBE833C944E6ED0A65450A56E1B5699AC0CE3F` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-xampp.conf` | `768EA1B075FA7F61DB3FAFC30B3CF0D13DD96D640FB831C34630CE1B07420D2F` |
| `C:/newserver/xampp2/apache/conf/httpd.conf` | `D4FD5AB28E9FAF90B117D3AABA12316B9E6E93C818E8D1611FB4B89CAE1538A7` |
| `C:/newserver/xampp2/mysql/bin/my.ini` | `72825B495B35B768EB370E1AA20F8EA5DDFD1259C2796C8118B4EF6CEB70BBE9` |
| `C:/newserver/xampp2/mysql/bin/mysql.exe` | `FAB7BC62528775096324F493AC1E1EF82B59D1A7B365B36D2E2EAAD1D07C40E9` |
| `C:/newserver/xampp2/mysql/bin/mysqld.exe` | `0EB36804D9B4EE1F8EF42E20510D130F8EE73F078A331E218DB7A2EBD3170032` |
| `C:/newserver/xampp2/php/php.exe` | `607E8D59868CF7656E232C58105CF765FD2014DB347EB28E300BD97E64BA0374` |
| `C:/newserver/xampp2/php/php.ini` | `CAD7904D9B494252B5ABCECA32BA66EFAD18083BEF1E1A99A180003DCC4BBD9C` |
| `C:\WINDOWS/System32/drivers/etc/hosts` | `6F1DBA52FB19A7469C7BA4CFBD823523293785BBA65AB9161DDE859BAD9A635B` |

| Original path | Bytes | Initial SHA-256 | Scope |
|---|---:|---|---|
| `.vscode/settings.json` | 842 | `81CE0D290FFB1395670C3CE05A6867A921D141AB57DDD033C5D5CB2A195A81D4` | Protected |
| `AGENTS.md` | 8898 | `29C61EE2EE9890AE5AF673E972C197BA775EF41529D7D65664E3C96925925C32` | Protected |
| `CHANGELOG.md` | 6553 | `B78892040BDC87A29191E842C4D9FB8146465D172BE3F40A4960C87364EB2CBD` | Authorized |
| `README.md` | 6948 | `3066E0569AD4EE9AFD1410D105E6A566F39CE0343250DAB15197B44D4586E77E` | Protected |
| `docs/DECISION_REGISTER.md` | 36068 | `FB85F9886FE8153F55947321C09A1ABC1C518AC3D2481CAD5ABB43391A3140A0` | Authorized |
| `docs/ENVIRONMENT_SETUP.md` | 14305 | `6090012A86923C4CE20A997817E8BA77C616F16BF0D167F083388015A9588638` | Authorized |
| `docs/KNOWN_ISSUES.md` | 13352 | `1CC4F12F1838A5A2151CCB047D81ED48CA88412D929E5FF8F52A3867E6D8083D` | Authorized |
| `docs/OPEN_REQUIREMENTS_DECISIONS.md` | 30332 | `F0EA41649E229533935D01F6333F91A5193FBEB6B3A5A7FB8E33D06CD6C59843` | Protected |
| `docs/PROJECT_STATUS.md` | 8561 | `FEA173A18CA00E0EE70FB5D3AF12E1F3B941822D059F3ECD707B65721AD4E917` | Authorized |
| `docs/README.md` | 3605 | `99123DD299BB37C5B2BE5844AB4A68BCEF6D0BDBC852B1924937631C02D97F04` | Protected |
| `docs/REQUIREMENTS_TRACEABILITY_MATRIX.md` | 50019 | `62393A03071B9C14AE2DBFBAE5A1C5EAC7C1CCAF1B594C27ECE4BD54A0480F30` | Protected |
| `docs/SRS.md` | 74727 | `1FB4760C4A95E5F9FC9C35A27DEA9D8509DB23581DA108B7CEF1473BE32B7250` | Protected |
| `docs/USE_CASES.md` | 40075 | `F30D4C2909B9CBBB813031C960CDCBA0DE8B4FE26518AD56D462068C83B69C8C` | Protected |
| `docs/architecture/ARCHITECTURE_TRACEABILITY.md` | 31380 | `AE91159A817ACBF2EA157FD4990547CB4F4BC65CC45E058325A08C48C667D227` | Protected |
| `docs/architecture/DEPLOYMENT_ARCHITECTURE.md` | 6261 | `6C9892151DE0C39E7D0F7ACFB5F9B1F07FC024931B2B0158640798C52142FDBE` | Protected |
| `docs/architecture/LICENSING_ARCHITECTURE.md` | 7670 | `F116FA493ECB6B8E2B364DFB6910D19325555BBD620C8A9E15F28D4CA2A3DCC1` | Protected |
| `docs/architecture/MODULE_ARCHITECTURE.md` | 15001 | `4BA1B1ED2256FA34D59973034F4950DDAE118E7AAD4AF7E1D9DB33A2C43C1D60` | Protected |
| `docs/architecture/README.md` | 1612 | `E7AFDCD0B2EDD18F51BC8842989869951155AB4EFCF9A05B63BF957107741DE5` | Protected |
| `docs/architecture/SECURITY_ARCHITECTURE.md` | 6650 | `64CB3DA1383D77EACDE3364DB5FB0AF4A5FED5F30B5AEAC7C709369AB7B37196` | Protected |
| `docs/architecture/SYSTEM_ARCHITECTURE.md` | 15011 | `50448B1CE0E7185D809C3060900FD79B6BC90849FE45096985E1F2632165967D` | Protected |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE.md` | 2511 | `3B8943D087DA289E75BB6226B42C706A72BE5424DAB0567DBE47FD6E351D75E5` | Protected |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE_TRACEABILITY.md` | 30168 | `7F819EED24A48F2B121428BEB04C344B4BD67527405EC5AAE4A9554285739AE3` | Protected |
| `docs/architecture/plugins/PLUGIN_AUTHORIZATION_AND_SCOPES.md` | 2228 | `4BDBF2FA842473B7E36755915910A57128BC10C3DCBEB1FFD7DA2F4C479C4723` | Protected |
| `docs/architecture/plugins/PLUGIN_CRUD_AND_UI_INTEGRATION.md` | 1590 | `2D7BC915A174FA6764ECC5813DC6DC5F8E20E140E71FB9FA1E3A1BB9E1558ACD` | Protected |
| `docs/architecture/plugins/PLUGIN_DATABASE_AND_MIGRATIONS.md` | 2528 | `5B5C32A92F249E36E191307CDE416E74F5839A3AA87438039ADFC42070AFB9BB` | Protected |
| `docs/architecture/plugins/PLUGIN_DEPENDENCY_AND_COMPATIBILITY.md` | 2344 | `77ED3606D2A4EAE12CC8B2B296202EE9F546AC4C4ECF9E8542ABD1923C642BE5` | Protected |
| `docs/architecture/plugins/PLUGIN_DEVELOPMENT_AND_DISTRIBUTION_GUIDE.md` | 3844 | `6311B87F57B8FE8D73AAD381E0D34F83E7DC69406DFDC8F999968F39CE4B3691` | Protected |
| `docs/architecture/plugins/PLUGIN_EVENTS_HOOKS_AND_SERVICES.md` | 1932 | `A35559BEA3A5A3686CA6F0558013C5A3C5A11266E0EC90CD5A72B05EFFC1970C` | Protected |
| `docs/architecture/plugins/PLUGIN_EXTENSION_CONTRACTS.md` | 7072 | `E1DC8569B2920D8B6DAE876444D46D66D9B7A0BCB3D674AD8AC0C4E039799A8F` | Protected |
| `docs/architecture/plugins/PLUGIN_FRONTEND_INTEGRATION.md` | 3119 | `01B40D804AE713575E7F1B7C5B9A236CEFB0B28921451654AAFD9D973A74304C` | Protected |
| `docs/architecture/plugins/PLUGIN_INSTALLATION_AND_ACTIVATION.md` | 3872 | `DBDAB31D00A65122E5872BA6CA00625373EF2F0918F108DA922346A1C81FD6EB` | Protected |
| `docs/architecture/plugins/PLUGIN_LICENSING_AND_ENTITLEMENTS.md` | 5005 | `E5AD02F7B78FD369EE588271E3BFA97F8135E637950B252716544D20B82303A3` | Protected |
| `docs/architecture/plugins/PLUGIN_LIFECYCLE.md` | 8925 | `33192BA44061E52C7BFBD0909525FEED5EB52B10AE44D029378E593EDA7FFB40` | Protected |
| `docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md` | 2225 | `5B1F58C1E47434063D4ADD85BB65639413C9698C89D6D3EDD2B392FE9E6EF274` | Protected |
| `docs/architecture/plugins/PLUGIN_REGISTRY_AND_DISCOVERY.md` | 4254 | `F7A3CA909395CE3792D6136450CBA1FAA137E6F17829D1CCE82AF21A4172D952` | Protected |
| `docs/architecture/plugins/PLUGIN_STRUCTURE_AND_MANIFEST.md` | 4102 | `87038C61F4CDAC9A272D9EA44B0F6757F3BFDBB64BEB31EED344A1C8F7E5D437` | Protected |
| `docs/architecture/plugins/PLUGIN_UNINSTALL_AND_RETENTION.md` | 1674 | `07F369DC1AC297B038B6D065DC98C4F23DFC0B77987BCF7FC9BB8156300D8E65` | Protected |
| `docs/architecture/plugins/PLUGIN_UPDATE_AND_RECOVERY.md` | 2297 | `0765B4E6340CB568192DA22239927038989D610E3E93526438393EFB1C991D8B` | Protected |
| `docs/architecture/plugins/PLUGIN_VALIDATION_AND_OPEN_DECISIONS.md` | 46769 | `961391EB21B2C9CED89443FA52165E4C718CBDBF76BA6205784BD647D1A46010` | Protected |
| `docs/architecture/plugins/README.md` | 2353 | `09730B8B5944872EF03F7EAFD033ABC4A3495BF7F0419724520A0A24E0F29431` | Protected |
| `docs/architecture/spa/ADMIN_LAYOUT_AND_DESIGN_SYSTEM.md` | 1632 | `E6D73FA13FDD2941E52B28EB3A4986AD69C7AEC7F569C7D85F0E5A4C2BFC5065` | Protected |
| `docs/architecture/spa/CRUD_FRONTEND_ARCHITECTURE.md` | 1721 | `53FB8A2DF1D29A3B7D1368675ADBA68A37AA8F2C55A03600114A5BEFA49737C6` | Protected |
| `docs/architecture/spa/DYNAMIC_FRONTEND_POC_SPECIFICATION.md` | 52522 | `7378907DD685F2807FA8C5DF8F8CBB8BC8BFFD180F70D434BD4974F7AD07A045` | Protected |
| `docs/architecture/spa/DYNAMIC_MENU_AND_NAVIGATION.md` | 1543 | `BB5B1E9DBE413AD0297F97F0889ED26A9D1179214FFA6CAD6E44B094F6757150` | Protected |
| `docs/architecture/spa/DYNAMIC_PLUGIN_FRONTEND_ARCHITECTURE.md` | 2464 | `DCE711D069A5A5E118DC1D3411B6E2C7F25BFC5C6377DBE66E764A22B2D11122` | Protected |
| `docs/architecture/spa/FORMS_TABLES_AND_USER_INTERACTIONS.md` | 2211 | `0552BFA2D405D95F8FD4BCB2ABA97B87AB25D2743EF2AAE7481E47C812166F6D` | Protected |
| `docs/architecture/spa/FRONTEND_ACCESSIBILITY_LOCALIZATION_AND_PERFORMANCE.md` | 1589 | `7FDBF68F6AB7A96462EA565B9EA009C2CA390181DF8A9664A76B79EC2BD1AD21` | Protected |
| `docs/architecture/spa/FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md` | 1727 | `54D4C2097017FED9002C7967696801B2F16538847F455065FCCD7C2A95705803` | Protected |
| `docs/architecture/spa/FRONTEND_ASSET_VERSIONING_AND_CACHE.md` | 1722 | `278666B6E5DEB724D0632135D16E276C61E64BE18121A5191A946A3F061790C4` | Protected |
| `docs/architecture/spa/FRONTEND_AUTHORIZATION_SCOPES_AND_LICENSING.md` | 2510 | `8D0EF8D909220EA537F1BA8F6EF5EE7E7AA5B5EFF968F3FD794FC033EDCD5F7A` | Protected |
| `docs/architecture/spa/FRONTEND_DEVELOPMENT_AND_DEPLOYMENT.md` | 2243 | `F66C979AD7DF63312AE4DFC31B322440A73B38BF3CD485E1F41AD30E88B38E7C` | Protected |
| `docs/architecture/spa/FRONTEND_ERROR_HANDLING_AND_RECOVERY.md` | 2396 | `167D45C13FF1FEC7167E2F6DB34E620BFB7EF0571374D152C2023BB77ADF87B7` | Protected |
| `docs/architecture/spa/FRONTEND_SECURITY_ARCHITECTURE.md` | 2585 | `66A523C36DFABC6E4F49EF9915FEC54B1CB7B2CE80DBDD367F0B130347809D8E` | Protected |
| `docs/architecture/spa/FRONTEND_STATE_AND_SESSION_ARCHITECTURE.md` | 1653 | `532C958241E5956D1577D3BF8CE505FF5CC464DA904B91BB4557482B4880762F` | Protected |
| `docs/architecture/spa/FRONTEND_STRUCTURE_AND_CONTRACTS.md` | 1710 | `A9F131FD78BF58F564FA2795126301FB06022479A99BDAF5A79E807A654D752D` | Protected |
| `docs/architecture/spa/INERTIA_NAVIGATION_AND_PAGE_RESOLUTION.md` | 2229 | `7836B11CB11FCEA9570061837A73EE3F9EBBC37BDAF61ECB6275026AE1CB781A` | Protected |
| `docs/architecture/spa/README.md` | 2730 | `471F1EC9952F644AA982F026F55A737B75523FFD3F9B4AAC04CBB89F3B794B8D` | Protected |
| `docs/architecture/spa/SHARED_COMPONENT_ARCHITECTURE.md` | 1259 | `D2355DBB189B2F63591B827E4C50F0AA45BA44A47F64D382F93A4A1F8CF66E34` | Protected |
| `docs/architecture/spa/SHARED_VUE_RUNTIME_AND_FRONTEND_SDK.md` | 1477 | `AF8D2A78867B568E9CF31DC05BAE81C70C443783E94F090E464C4B263BA16E45` | Protected |
| `docs/architecture/spa/SPA_ARCHITECTURE.md` | 2480 | `A07FED618245B96FAEDA28B070EC0C2D18FD61133936F71468B0BFF2ADAB7A9A` | Protected |
| `docs/architecture/spa/SPA_ARCHITECTURE_TRACEABILITY.md` | 63619 | `F00EFE7E2B744E037F555298A6053333D3EA3CE650DEF6CD9D2BE6971C193FFC` | Protected |
| `docs/architecture/spa/SPA_VALIDATION_AND_OPEN_DECISIONS.md` | 133410 | `A49526CEDFDA1A11FBEB24B02F37FE46B655A65594F716C8FA881315607491B3` | Protected |
| `docs/database/BRANCH_MANAGEMENT_DATA_MODEL.md` | 2058 | `852DEE41D32548ACD56FD290A6751C57FB3A62E93E8AC285ADB755294F8E047C` | Protected |
| `docs/database/CONCEPTUAL_DATA_MODEL.md` | 1792 | `0755869E2F3593DA74743D9B21FD250035FD15F3816B8DF75826AFF56AE754CA` | Protected |
| `docs/database/DATABASE_ARCHITECTURE.md` | 5493 | `89016222976A2ED32E5E267696F4DF93AA5EBCF210FAF8C11677D7144678A4E1` | Protected |
| `docs/database/DATABASE_CONSTRAINTS_AND_INDEXES.md` | 4116 | `16370A6D3429D4E9EB4CE768FDA9BF5F11B8AF7ED40FE5FF012C4274AB173C1B` | Protected |
| `docs/database/DATABASE_ERD.md` | 8939 | `137E54089A07A57F401EFC2A41FFAB016D85334FF267EC1E4D01811ADF7383AB` | Protected |
| `docs/database/DATABASE_MIGRATION_PLAN.md` | 1507 | `A25E587960BEF14381ED61D17584B84306DC934AE292E6AD332080E9D971C41F` | Protected |
| `docs/database/DATABASE_OPEN_DESIGN_DECISIONS.md` | 3580 | `ACD0AA916DF9DF978599B2D44EA3D6E34C9C9F393D01F2D0F39E9BADE6D9D757` | Protected |
| `docs/database/DATABASE_SECURITY_AND_GOVERNANCE.md` | 1858 | `85D8CD9B4E36C3FDF1E4D5DD70D670F8FDD3020CF71EFCEFF782549E860D7AE2` | Protected |
| `docs/database/DATABASE_TRACEABILITY_MATRIX.md` | 30671 | `0DCBAADF80918D3792B8AE03BCE6EAF161C80D994305F01EB8748334CE1063EF` | Protected |
| `docs/database/DATABASE_TRANSACTION_DESIGN.md` | 4229 | `78EB6C97BBC524210674B0329835A9F112F268520A2DA7522BED9620474A951F` | Protected |
| `docs/database/DATABASE_VALIDATION_PLAN.md` | 4356 | `5FEAFA51CDC8BD132B29AAA8C32FFEDB4FF179CEC061AB97F2F2529604E5C849` | Protected |
| `docs/database/DATA_DICTIONARY.md` | 81870 | `07730A4CDA1F61ED1946DEFBDFF87646A52DA8C19A1D13F8F48EE5AC5D59BFE0` | Protected |
| `docs/database/LICENSING_DATA_MODEL.md` | 4092 | `1B58F19C54CB76DA36076A737FAAF81A34B1E71710AFE909C547E894F693D7A6` | Protected |
| `docs/database/LOGICAL_DATA_MODEL.md` | 3526 | `C2E5BF494E07DA6CE53EA913A944F83D49770F83D47B899BB8C48E12F61DFE3C` | Protected |
| `docs/database/PLUGIN_DATABASE_ARCHITECTURE.md` | 1551 | `81F914D34D9A9D480F229C04FDB49672B477D65BA57DB5FCE43164418D7EA083` | Protected |
| `docs/database/README.md` | 1630 | `744FEAE57F22C5C7FA6545BEE77705EC214ECAD484BA3054C41F48BC12AEDF0B` | Protected |
| `docs/plugins/BRANCH_MANAGEMENT_SRS.md` | 14685 | `DBFBA47DDFB4879F041231504D32E0D532B3DEEA68667F64EFAD59ADD9875F3C` | Protected |
| `docs/roadmap/ARCHITECTURE_AND_DECISION_TRACEABILITY.md` | 11679 | `B14FD7350EA64E48510A5CDB37A6ADB1F73DF6D48BE95F04F0D976ECD1B13847` | Protected |
| `docs/roadmap/COMMERCIAL_LICENSING_IMPLEMENTATION_PLAN.md` | 2174 | `7523F562BF9D884B999FF30A2B2A6985C530711D1BF8CA922A0BBB358B419ACB` | Protected |
| `docs/roadmap/CRITICAL_PATH_AND_BLOCKER_ANALYSIS.md` | 1645 | `27F7D4096957F36725525EF158E2BCD7E95C7C807AA7D4724D6E3F14A8F63613` | Protected |
| `docs/roadmap/DATABASE_IMPLEMENTATION_PLAN.md` | 2336 | `18E13691BBE4D0FF62233B63208F5EE97A0649294F712941A7FEB5EE6785DFB1` | Protected |
| `docs/roadmap/DEVELOPMENT_WORKFLOW_AND_CHANGE_CONTROL.md` | 2501 | `03BBEBB94F579D813D68873BE4C9F9C4017CE90D56321C1E06D63CEFB7B9EBF5` | Protected |
| `docs/roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md` | 58486 | `C6E077764158A45BD7C9E12FE7C8A2A57EFF912FBC510EF15DEC00BD7E4D059C` | Protected |
| `docs/roadmap/ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 65645 | `7553F9F9EF5CD94375AF23BFB01A1F26F4C0C3850CDE5D3F66A70F1DE62A8584` | Protected |
| `docs/roadmap/IMPLEMENTATION_SEQUENCE.md` | 1157 | `0A1116ECA41965D75C89B23FF99DC73AFF25A74E87387E823B7AEC4FABF0ECD5` | Protected |
| `docs/roadmap/MASTER_DEVELOPMENT_ROADMAP.md` | 2640 | `0E2DBDAEA29E6B7E0FAB556C77301762DB9AF2C598390B5C02D5B5577F1D6729` | Protected |
| `docs/roadmap/OPEN_DECISION_RESOLUTION_PLAN.md` | 7547 | `7AE93EC1F8828EFF2EDAF7251BB3130DFB815BE7FFAB89534316A9D872C13D2B` | Protected |
| `docs/roadmap/PLUGIN_AND_FRONTEND_IMPLEMENTATION_PLAN.md` | 3349 | `63C807FA4B9D4332F9683D1139ADC1EA68F9863D2126F30BB248A7245890ABE6` | Protected |
| `docs/roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 185673 | `3ABBCB23290A1C70FD9EDAB5E3A11E32C23A1FDEE5919762779C57D2E66311CB` | Authorized |
| `docs/roadmap/PRE_INSTALLATION_READINESS_PLAN.md` | 2585 | `386825C228869B43EEFFA55B84E81DEB3C0C33FE5FE3D7D4ADE9912BE6FBAF16` | Protected |
| `docs/roadmap/PSD_009_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 85249 | `DC2E7FA13E50F885B6396C339BBD0C70F54375FA9741B3B554B4DE789C94172E` | Protected |
| `docs/roadmap/PSD_010_HANDOFF_AND_AUTHORIZATION_CHECKLIST.md` | 2130 | `0F168B17A40433BDF5FAF828EA8569983B1FEFA49C416E23E96669C4EA97146E` | Protected |
| `docs/roadmap/QUALITY_GATES_AND_DEFINITION_OF_DONE.md` | 5557 | `ACA77456C4DB3FB29702FE983CB0BDDA1EE742576053C5E8080F696819AD5441` | Protected |
| `docs/roadmap/README.md` | 2886 | `EEEC9BB309E902DB1890C08355030B0A0658C7DBE3CDEB3AE0BCACEF3054AA2F` | Authorized |
| `docs/roadmap/RELEASE_AND_MILESTONE_PLAN.md` | 5435 | `2609E27795F6A626A14F7F32DF2AE8409CCF862FA2D48E23A2C3FC8423A6CF25` | Protected |
| `docs/roadmap/REQUIREMENTS_TO_TASK_TRACEABILITY.md` | 44658 | `F858ACB9729866576861E44B1529A7C2A919B6EC4A62C43E18F8CB08F1D2C560` | Protected |
| `docs/roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md` | 9330 | `CCC93F2A3A3FC45AC395F624167F50E23095FC925A751D5D138D48C28BCB6FC6` | Authorized |
| `docs/roadmap/RISK_DEPENDENCY_AND_RELEASE_READINESS_REGISTER.md` | 5978 | `4B0BDAB3495DD4C8470B3489F32ACEAEB7B9F0BA9816D1224E2A07F81A30DE96` | Protected |
| `docs/roadmap/SECURITY_IMPLEMENTATION_ROADMAP.md` | 35199 | `2D3F3824FFE871B045C2A8245C5D443A4D3F729D2C1F838F1FB2B9E6E4E44FF3` | Protected |
| `docs/roadmap/STANDARDS_TO_TASK_TRACEABILITY.md` | 17694 | `F0255AB34B1DA7D0815F76B3E28A690CE60CBC31847C6DFE09D56A8CBF3C9355` | Protected |
| `docs/roadmap/TASK_DEPENDENCY_MATRIX.md` | 4096 | `A4CE93AA5560921DF9599F384A05480B45EF5CAA94B8E5C69C2E27F2F05E35E0` | Protected |
| `docs/roadmap/TASK_REGISTER.md` | 210567 | `43D142FA4E8CA26A68B088FE30B6C72E5E80C93043BF2B5E1A0608667400D243` | Authorized |
| `docs/roadmap/TESTING_AND_VALIDATION_ROADMAP.md` | 27113 | `CC91D5417C49B5EB433D10868D7089190EDE1CB0DD38D56B7D3A4B355DB1EF48` | Protected |
| `docs/roadmap/WORK_BREAKDOWN_STRUCTURE.md` | 7260 | `C5C140F87A6B8F7186B80A60CF3296E9611C9CE011F5C0E840308FFEC7819379` | Protected |
| `docs/security/PROTECTED_ASSETS_AND_TRUST_BOUNDARIES.md` | 12524 | `B62C141384B8A366DB85F6332DACE5B654AA204E0CAFFB29B8BCF35ECDDA0479` | Protected |
| `docs/security/PSD_008_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 107171 | `915D8951D32A5BEC4CE174D4A60E9F2C281624CCE321EDE08FCEE0579E66B54A` | Protected |
| `docs/security/README.md` | 849 | `AF66FAE09EE5AE3F2874A66A93D36855E64932A35741E4CA2BBFAC6D97FE7E32` | Protected |
| `docs/security/SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md` | 58025 | `263B0667E7098883CCB56BB321728D94A976C9C12F250D57F081C5B68B87A581` | Protected |
| `docs/security/SECURITY_OPEN_DECISIONS.md` | 2783 | `D7F022ACF5292860FE6745882B1D7AC86205C5845F57D280542C3E108321477D` | Protected |
| `docs/security/SECURITY_RISK_REGISTER.md` | 7890 | `BAE37F267E5850B2502776A8E5C530AD88D1E246E8A84EF9BF8553856D57022E` | Protected |
| `docs/security/THREAT_MODEL.md` | 6908 | `059D7846BF9D681E835F4466F24569C6FC959C82F0D86EE3F4628DEB37B63677` | Protected |
| `docs/security/THREAT_SCENARIO_REGISTER.md` | 316220 | `418D5AF288E1B06D7ED8D34094D557CB64B293494D369E4E324879306ECD848C` | Protected |
| `docs/standards/AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md` | 1856 | `495204A050C247D1B1D5621E105E68B8A88D5ADB0177FAB36B166A35B5E73DF7` | Protected |
| `docs/standards/APPLICATION_SECURITY_STANDARDS.md` | 1647 | `570061250B58F476F0625E05DDCB7FC91D20B9D593F46E467B9F950911092EF5` | Protected |
| `docs/standards/AUTHENTICATION_AND_SESSION_SECURITY.md` | 1882 | `7CCBD9BBA2C17B5D05559F6B94A6D1EF44519735AC53961A064D58712D158611` | Protected |
| `docs/standards/AUTHORIZATION_AND_SCOPE_SECURITY.md` | 2060 | `B37CE7E887E60999701557E26FFC30523F8288DA42C00AB41EB964FD58ABAE15` | Protected |
| `docs/standards/BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md` | 1365 | `B70EBB4AB76D6152B3B06BA6E534A08E78605299732CDEB818F2BF679AE73C42` | Protected |
| `docs/standards/CODE_COMMENTS_AND_DOCUMENTATION.md` | 1988 | `5465CD5C9842F054DC02E1D04FE7168561FEEB38976C4DE54484F91720E7D691` | Protected |
| `docs/standards/CODE_ORGANIZATION_AND_NAMING.md` | 1596 | `991BEAA1AE569F0EF4884FB272162782D47594D6F80C11AF70DE0216E537FF06` | Protected |
| `docs/standards/CODE_REVIEW_AND_QUALITY_GATES.md` | 1907 | `585C36EA0716F592A0CAE6F9E89B95D3C3E6A789693209B441482FAEA9D6DEF7` | Protected |
| `docs/standards/COMMERCIAL_LICENSING_SECURITY.md` | 2562 | `4DBFA56E8A53A95B64FE586DFFA12871CC55D37CCDF982F2B8C78B1F381A6FE5` | Protected |
| `docs/standards/DATABASE_CODING_STANDARDS.md` | 1663 | `12F71AE4ABBEF94A6D597B130FEC9DB03080823C75DF28C36613182E80A8C811` | Protected |
| `docs/standards/DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md` | 2072 | `E04481F4AFA9157DE9522D3203E578E276BED15ABD9E19228FB78125A0F4908C` | Protected |
| `docs/standards/DATA_PROTECTION_AND_RETENTION_STANDARDS.md` | 1257 | `4D72E6535FAD929F3B269A46D1774F857F4B4F6D7BD763DD66FDA7A456C8ADF2` | Protected |
| `docs/standards/DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md` | 1323 | `210D2BCC302482A7A953ED0B8ECD6EBE0083B00A87A692A43F00154B12BE55EF` | Protected |
| `docs/standards/DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md` | 1834 | `2A74F39B6F16D51328F69855615A3C879B5C17523F0610D4461C91C56AD0A243` | Protected |
| `docs/standards/ENGINEERING_STANDARDS.md` | 1596 | `4CBF314B4FEDC4010E2E9E9A3FC6DC808B964BAF9631D9968A61769DF1A54835` | Protected |
| `docs/standards/ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md` | 1608 | `0977603D22C9DA21F95B21707FE46B96C26B721B1313566BEBD04C381AD1FE43` | Protected |
| `docs/standards/FILE_API_AND_INTEGRATION_SECURITY.md` | 1947 | `AE7D7FCB817DF3A4F391FB9CDC83766A451F9836F1E4E818D43E0AB22B1D293E` | Protected |
| `docs/standards/FRONTEND_SECURITY_STANDARDS.md` | 1994 | `BA79971A709829F8A0ABC977BAB31EB859EF5294CBA265472A935545B621F236` | Protected |
| `docs/standards/HTML_CSS_AND_BOOTSTRAP_STANDARDS.md` | 1495 | `E13B707C6BD550B280D91D8DBD089C7F2ED8716E6E5A41EF99EFD170D5576D48` | Protected |
| `docs/standards/INERTIA_AND_FRONTEND_STANDARDS.md` | 1686 | `4E84F4D3EE702C60A4C62C50BA4C473F22A54D39E9887062508F42913641162A` | Protected |
| `docs/standards/JAVASCRIPT_CODING_STANDARDS.md` | 1195 | `23D7DD48BDCC633C3875B049C2A97DA10DF6B3D7F31160C21831EA7921528760` | Protected |
| `docs/standards/LARAVEL_CODING_STANDARDS.md` | 3067 | `C26082E41D79159592CB4444B5BB2F694773569546B854374C29182048BB0384` | Protected |
| `docs/standards/PHP_CODING_STANDARDS.md` | 1962 | `83C17394D81855AEDA3808A1D2FEB9CA3E9A2906D47B4ED5711B81F04CC246D4` | Protected |
| `docs/standards/PLUGIN_DEVELOPMENT_STANDARDS.md` | 1743 | `326C11CD8F72862384D33E000AD9F2F5CE37418CB5F362777D8C21A9EC3CADD2` | Protected |
| `docs/standards/PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md` | 2535 | `FE78CBB3CAAED3C5E07F908A3A20909B481EA5094A33839806C4AEBD12DCF470` | Protected |
| `docs/standards/README.md` | 16503 | `0921380C0408C4210F2BEE099E348770D5D0047E88BA7DA4FE99FEB7F56CDCE0` | Protected |
| `docs/standards/SECRETS_LOGGING_AND_AUDIT_STANDARDS.md` | 1642 | `4CB74F7F1E3C16E9A4D0CE7379E26C04ECF8E9F12AF464222E31CD2376D24F72` | Protected |
| `docs/standards/STANDARDS_TRACEABILITY_MATRIX.md` | 73857 | `11F15D6F6DCFAAF076FF5A941648586E711F1D6AC0FADEE8A837CDDFF87FDF41` | Protected |
| `docs/standards/TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md` | 2032 | `A87275A79496C050726E02D6C5B7EAD5A182E8743BBEA38CFBE7C56674B10B69` | Protected |
| `docs/standards/VUE_CODING_STANDARDS.md` | 1482 | `E703FD5EBE9312EAA3A7C58D5B08AEC76DDB8EE0435656BE24159D4837865269` | Protected |
| `scripts/composer.ps1` | 1143 | `C47AD069D81346A98A4EB10D341BE424913E995DA5FB306A0E464187F1CC1BD4` | Protected |
| `scripts/php.ps1` | 437 | `9F6FDBD4119569A70F6D67365EE1D904DFB0C9C74FCC70BBE90E95B9FCC6F6BD` | Protected |
| `scripts/psd-env.ps1` | 2707 | `1B279D2EE65FBD65AEA1A1228B8932BF160D4B9E574C88C23CDAE5B8ABF35C66` | Protected |
| `scripts/verify-environment.ps1` | 13490 | `4147142202B4BE03AD0F2F5632EE7E8C8528D3C4683CEA1C64B1D283FFBE1A49` | Authorized |

### 42. Rollback and temporary artifact cleanup

Rollback was not triggered. Backup hashes were verified before edits and retained. Restore only authorized affected files after validating the saved hashes and confirming no concurrent changes. Timeouts killed the specific child and disposed process handles. Focused fixtures used memory only. No disposable file or web artifact remains.

### 43. Remaining blockers and owner evidence requirements

Run the following once in a fresh standalone Windows PowerShell 5.1 opened in PSD and once in a new actual PSD VS Code integrated terminal, letting its profile activate automatically. Share only the shown output. The verifier remains a script invocation so its exit code is observable without closing the terminal.

~~~powershell
Set-Location -LiteralPath 'C:\newserver\xampp2\htdocs\psd'
$PSVersionTable.PSEdition
$PSVersionTable.PSVersion
(Get-Command php).Source
& .\scripts\composer.ps1 --version
"Composer wrapper exit: $LASTEXITCODE"
& .\scripts\verify-environment.ps1
"Verifier exit: $LASTEXITCODE"
~~~

For web evidence, the owner can first provide only PHP version or PHP web-server information already shown by the existing authenticated local phpMyAdmin interface, if displayed. Continue to treat SAPI, loaded INI and extensions as missing unless supported by reliable scoped values. If that interface is insufficient, obtain separate owner authorization for a serving-boundary loopback-only diagnostic route or an isolated Apache instance with equivalent runtime configuration, explicit local-only IPv4/IPv6 listening, restricted route, bounded lifetime and verified cleanup. Do not alter the active XAMPP configuration under current authorization.

### 44. PRE-01 readiness-gate assessment

No PRE-01 acceptance recommendation. Mandatory corrected Desktop/VS Code execution and safe live PHP-web evidence remain outstanding. Historical database and CLI facts do not satisfy the web gate. No broader changes are authorized.

### 45. Final execution status and review handoff

**PRE-01 — COMPOSER CORRECTED — OWNER VERIFICATION PENDING**

| Register | Total | PASS | FAIL | BLOCKED | UNVERIFIED | PARTIAL | Not applicable |
|---|---:|---:|---:|---:|---:|---:|---:|
| Original tests, current consolidated | 125 | 113 | 0 | 8 | 1 | — | 3 |
| Original acceptance, current consolidated | 206 | 191 | 0 | 9 | — | 2 | 4 |
| Supplemental tests | 64 | 53 | 0 | 9 | 0 | 0 | 2 |
| Supplemental acceptance | 100 | 89 | 0 | 7 | 0 | 0 | 4 |

Stop at PRE-01 review. DEC-014 remains mandatory and pending, with all 52 scenarios unexecuted. DB-A01–03 remain proposed. PRE-02, PRE-03, PSD-010 and application implementation remain unstarted.


## Final owner evidence and existing endpoint assessment

**PRE-01 — PARTIAL — SAFE WEB RUNTIME VERIFICATION BLOCKED.** This section records subsequently supplied owner-executed, architect-reviewed Windows PowerShell and authenticated web evidence. Codex independently performed only read-only file/configuration assessment and integrity checks during this synchronization. All preceding execution, failure and availability records remain historical evidence.

### Composer owner verification

| Context | Actual PHP default and PATH | Direct Composer | Corrected verifier |
|---|---|---|---|
| Actual activated PSD VS Code, Desktop 5.1.26100.9711 | XAMPP2 PHP 8.4.27, one XAMPP2 PHP PATH entry. Loaded CLI INI at C:\newserver\xampp2\php\php.ini and extension directory at C:\newserver\xampp2\php\ext. Extension-directory query exit 0. | 2.10.3 under PHP 8.4.27; normal and verbose exits both 0 | Composer PASS; all 22 CLI extensions loaded; exit 2, failures=0 warnings=0 unverified=3 blocked=0 |
| Initial owner standalone attempt | XAMPP2 remained the command default. Reason for that process-local PATH state unestablished. | Corrected Composer success corroborated | Successful Composer verification; excluded as unactivated evidence |
| Owner standalone retest | XAMPP2 again remained the command default. | Corrected Composer success corroborated | Successful Composer verification; excluded as unactivated evidence |
| Owner controlled unactivated Desktop 5.1.26100.9711 child | NoProfile child rebuilt its process-only PATH from persistent Machine and User values. XAMPP1 PHP 8.3.35 default, zero XAMPP2 PHP PATH entries. | Composer 2.10.3 ran under PHP 8.4.27 at C:\newserver\xampp2\php\php.exe; normal and verbose exits both 0 | Composer PASS, default XAMPP1 INFO, all required and feature CLI extensions passed; exit 2, failures=0 warnings=0 unverified=3 blocked=0 |

The owner inspected persistent PATH. User PATH contained no matching XAMPP PHP entry; Machine PATH contained C:\newserver\xampp1\php. The controlled child did not alter its parent. After exit, the parent still resolved XAMPP2 then XAMPP1. The three unverified verifier checks remain context-specific, with independent historical owner evidence for live service identities and database metadata. Original failed Composer runs and Codex Desktop script-launch restrictions remain recorded above.

**PRE01-F01 — CORRECTED AND RUNTIME VERIFIED — FINAL INDEPENDENT SOURCE REVIEW PENDING.** No repetition of successful owner Composer checks is required by this synchronization.

### Web runtime evidence from the authenticated localhost Home page

The owner used phpMyAdmin 5.2.3 and the architect reviewed the screenshot. The Web server panel displayed Apache/2.4.65 (Win64), OpenSSL/3.5.1, PHP/8.4.27, and libmysql - mysqlnd 8.4.27. It explicitly showed mysqli, curl, mbstring and sodium. These are four of the 22 tracked modules, including two required and two feature modules. The remaining 18 modules are unverified; no presence or absence is inferred. The Database server panel displayed 127.0.0.1 via TCP/IP, MariaDB 10.11.16-MariaDB, protocol 10 and UTF-8 Unicode (utf8mb4). That corroborates existing owner database results.

Apache-served PHP version and displayed Apache/OpenSSL versions are now established. Actual web SAPI, loaded php.ini, extension directory, the remaining module checks and web OPcache are not shown. CLI and static PHP handler settings do not establish these live values.

### Read-only existing endpoint assessment

Used XAMPP2 httpd.exe with explicit -d and -f and config-test DUMP_VHOSTS/DUMP_INCLUDES, exit 0. This parsed the installed candidate config without an HTTP request or service restart. The dump confirmed the main file and includes for XAMPP PHP/aliases, vhosts, SSL, Apache info/status, userdir, proxy and AJP. The vhost dump listed *:443 at the SSL include. HTTP uses the primary htdocs root and the default SSL vhost also names htdocs. Current CIM access to read the active process paths was denied, so live routing is bounded by the historical owner PID/listener evidence and the parsed on-disk configuration.

| Candidate | Filesystem and configured mapping | Access and sufficiency |
|---|---|---|
| Existing XAMPP dashboard PHP info file | C:\newserver\xampp2\htdocs\dashboard\phpinfo.php, document-root mapping /dashboard/phpinfo.php | Source invokes full phpinfo. No root/dashboard .htaccess or dashboard-specific loopback rule was found. The htdocs directory has Require all granted and the SSL vhost shares the root. Historical Apache listeners were wildcard IPv4/IPv6. Alternative host access via the same document root could not be excluded. Effective loopback-only isolation is unproved. No request sent. |
| Existing phpMyAdmin PHP information feature | PhpInfoController under C:\newserver\xampp2\phpMyAdmin, application route /phpinfo under the /phpmyadmin alias | Alias directory has Require local in the included XAMPP rules and no .htaccess was present at its root. The controller gates on ShowPhpInfo, stock default is false, no override was found in the inspected config.inc.php, and owner Home had no info link. No usable existing endpoint was established. The route was neither enabled nor requested. |
| Apache server-info and server-status | mod_info/mod_status locations /server-info and /server-status, included httpd-info.conf | On-disk rules show Require local. These handlers do not establish PHP SAPI, loaded INI or all modules. Neither was requested. |
| Existing XAMPP status/other routes | Candidate htdocs/xampp/status.php absent. Existing AJP mapping /examples and separate PHP CGI and phpMyAdmin aliases are distinct routes. | No existing equivalent confirmed for the live Apache PHP fields, and no independently verified live path restriction covers the general dashboard document-root mapping. |

**No safe existing diagnostic endpoint was established.** No endpoint was accessed for sensitive output, created, enabled, modified or deleted. No HTTP probe or exposure test was performed. No cleanup was required. This does not establish internet reachability of any route.

### Individual register reconciliation

Unlisted IDs retain their preceding evidence and disposition. A partially observed list is not a passing complete module test.

| ID | Prior | Current | Evidence |
|---|---|---|---|
| PRE01-T43 | BLOCKED | PASS | Owner authenticated Home page reports Apache-served PHP 8.4.27. |
| PRE01-T44 | BLOCKED | BLOCKED | Web SAPI not displayed. |
| PRE01-T45 | BLOCKED | BLOCKED | Loaded web INI not displayed. |
| PRE01-T46 | BLOCKED | BLOCKED | Web extension directory not displayed. |
| PRE01-T47 | BLOCKED | BLOCKED | Four tracked modules confirmed. Complete set remains unavailable. |
| PRE01-T48 | BLOCKED | BLOCKED | CLI and web PHP versions match. Full comparison remains incomplete. |
| PRE01-T110 | PASS | PASS | Current post-correction owner actual integrated verifier run recorded. |
| PRE01-AC-068 | PARTIAL | PARTIAL | Parsed installed includes and vhosts. Active service configuration arguments and effective route isolation remain unproved. |
| PRE01-AC-070 | PARTIAL | PASS | Owner Apache server panel reports OpenSSL/3.5.1. No separate HTTPS handshake tested. |
| PRE01-AC-072 | BLOCKED | BLOCKED | Existing localhost interface observed. Intended diagnostic route not established. |
| PRE01-AC-074 | BLOCKED | BLOCKED | No eligible diagnostic route with proven effective loopback isolation. |
| PRE01-AC-077 | BLOCKED | PASS | Owner Home page establishes actual Apache-served PHP 8.4.27. |
| PRE01-AC-078 | BLOCKED | BLOCKED | Actual web SAPI not displayed. |
| PRE01-AC-079 | BLOCKED | BLOCKED | Actual loaded web php.ini not displayed. |
| PRE01-AC-080 | BLOCKED | BLOCKED | Actual web extension directory not displayed. |
| PRE01-AC-081 | BLOCKED | PARTIAL | curl and mbstring confirmed among required modules. mysqli and sodium confirmed among feature modules. The other 18 remain unverified. |
| PRE01-AC-082 | BLOCKED | BLOCKED | Actual web OPcache not displayed. |
| PRE01-AC-083 | BLOCKED | PARTIAL | CLI and web version match, with four common verified modules. Remaining fields prevent full comparison. |
| PRE01-AC-147 | PASS | PASS | Owner repeated the actual integrated verifier after correction and recorded exit 2. |
| PRE01-C29 | BLOCKED | PASS | Actual owner activated VS Code Desktop 5.1 ran the full corrected verifier. Composer PASS, wrappers exit 0 and verifier exit 2. |
| PRE01-C30 | BLOCKED | PASS | Owner controlled unactivated Desktop 5.1 child ran full corrected verifier with XAMPP1 default, zero XAMPP2 PATH entries and wrapper exit 0. |
| PRE01-C45 | BLOCKED | PASS | Actual owner VS Code integrated terminal verified Composer 2.10.3 under approved PHP 8.4.27 and 22 CLI modules. |
| PRE01-W05 | BLOCKED | BLOCKED | Existing dashboard endpoint lacks proven loopback isolation; phpMyAdmin information route disabled by default and absent from Home. |
| PRE01-W06 | PASS | PASS | Owner authenticated Home page safely provides Apache/OpenSSL/PHP versions and four web modules. |
| PRE01-W08 | BLOCKED | PASS | Owner authenticated Home panel reports actual PHP 8.4.27. |
| PRE01-W09 | BLOCKED | BLOCKED | Actual web SAPI unverified. |
| PRE01-W10 | BLOCKED | BLOCKED | Actual loaded web INI unverified. |
| PRE01-W11 | BLOCKED | BLOCKED | Partial observation of four tracked modules. Remaining 18 unresolved. |
| PRE01-W12 | BLOCKED | BLOCKED | Version agrees across CLI and web. Full comparison awaits remaining web fields. |
| PRE01-FC-041 | BLOCKED | PASS | Actual owner activated VS Code Desktop 5.1 full verifier passed Composer. |
| PRE01-FC-042 | BLOCKED | PASS | Owner controlled unactivated Desktop 5.1 child full verifier passed Composer and marked XAMPP1 INFO. |
| PRE01-FC-045 | BLOCKED | PASS | Owner and architect supplied actual activated integrated terminal output. |
| PRE01-FC-060 | PASS | PASS | Finding is corrected and runtime verified; final independent source review pending. |
| PRE01-FC-067 | PASS | PASS | Existing authenticated Home alternative establishes only displayed web runtime fields. |
| PRE01-FC-069 | BLOCKED | PASS | Apache-served PHP version 8.4.27 displayed by authenticated Home. |
| PRE01-FC-070 | BLOCKED | BLOCKED | No web SAPI value shown. |
| PRE01-FC-071 | BLOCKED | BLOCKED | No loaded web INI value shown. |
| PRE01-FC-072 | BLOCKED | PARTIAL | Four modules directly shown, including curl and mbstring among the required set; the full required set remains unverified. |

| Register | Total | PASS | FAIL | BLOCKED | UNVERIFIED | PARTIAL | Not applicable |
|---|---:|---:|---:|---:|---:|---:|---:|
| Original tests | 125 | 114 | 0 | 7 | 1 | 0 | 3 |
| Original acceptance | 206 | 193 | 0 | 6 | 0 | 3 | 4 |
| Supplemental tests | 64 | 57 | 0 | 5 | 0 | 0 | 2 |
| Supplemental acceptance | 100 | 93 | 0 | 2 | 0 | 1 | 4 |

### Remaining owner action and integrity

The next decision is separate authorization for a narrowly scoped, temporary metadata-only route on the same live XAMPP2 Apache/PHP context. A proposed authorization should identify the exact route and serving-boundary access control, independently establish IPv4/IPv6 loopback-only access across aliases and virtual hosts before creation, ensure the response contains only the outstanding fields, and require verified removal and denial after cleanup. An alternative already trusted restricted administrative interface is acceptable if it establishes those same live fields. Do not use the existing dashboard phpinfo page or enable the phpMyAdmin PHP information feature under the current scope. Independent source review of PRE01-F01 remains requested; no further Composer owner evidence is needed.

Eight previously authorized governance documents and this existing report were synchronized. All 139 other project files, including the verifier and wrappers, remain byte-identical. The original report remains an exact preserved byte prefix, and the file count remains 148 with no additions or deletions. No technical, endpoint, database, SQL-mode, persistent PATH or server configuration changes occurred. PRE01-F02–06 remain open downstream. DEC-014 remains mandatory and pending. DB-A01–03 remain proposed. PRE-02, PRE-03 and PSD-010 were not started. No formal PRE-01 acceptance is recorded.


## PRE-01-WEB-01

### 1. Executive summary

**PRE-01-WEB-01 — PREFLIGHT BLOCKED.** Installed configuration parsed successfully. This session could not establish current Apache process/worker or listener ownership, configuration attribution, or direct loopback access. No marker, diagnostic, service-control action or configuration mutation occurred.

### 2. Owner authorization

Owner authorization, verbatim:

> "I approve the proposed PRE-01-WEB-01 Owner Authorization in full. Prepare the complete consolidated Codex implementation and verification prompt with detailed security boundaries, temporary access-control procedures, preflight checks, positive and negative tests, cleanup, rollback, SHA-256 integrity verification, acceptance criteria and validation report. Any necessary Apache reload or restart requires separate owner confirmation."

The separate service-control gate applies to both activation and restoration.

### 3. Scope and prohibited operations

This is PRE-01 read-only preflight plus authorized documentation and external export. No route, restart, reload, firewall, hosts, persistent PATH, PHP/phpMyAdmin/MariaDB configuration, database, application or package operation. No privilege escalation or sandbox workaround.

### 4. Initial PRE-01 status

Parent status remains **PARTIAL · SAFE WEB RUNTIME VERIFICATION BLOCKED**. PRE01-F01 is corrected and runtime verified, final independent source review pending. Successful Composer work was not repeated.

### 5. Existing validation register baseline

Reconciled preceding rollups: original tests 114 PASS, 7 BLOCKED, 1 UNVERIFIED, 3 not applicable. Original criteria 193 PASS, 6 BLOCKED, 3 PARTIAL, 4 not applicable. Corrective supplemental tests 57 PASS, 5 BLOCKED, 2 not applicable. Corrective supplemental criteria 93 PASS, 2 BLOCKED, 1 PARTIAL, 4 not applicable.

### 6. Execution environment

Baseline 2026-12-07T03:17:29.0330075+06:00, Asia/Dhaka (UTC+06:00). PowerShell Core 7.7.0, non-administrator token, root `C:\newserver\xampp2\htdocs\psd`. Both XAMPP installation roots were present. Governance and prior runtime, readiness, dependency and deployment/verification standards were reviewed.

### 7. Current Apache process identity

Get-Process did not expose an Apache process in this context; filtered Win32_Process CIM access was unavailable. The current PID, parent, workers and actual binary cannot be confirmed. Historical owner evidence identifies XAMPP2 httpd.exe; those PIDs were not reused as live evidence.

### 8. Listener ownership

Get-NetTCPConnection query for ports 80 and 443 failed because CIM access was unavailable. Historical owner IPv4 and IPv6 wildcard listeners remain point-in-time evidence. Current ownership is unverified. The Apache service-name query could not open the Service Control Manager.

### 9. Active configuration assessment

Explicit approved binary parsed installed main file and included mpm, autoindex, languages, userdir, info, vhosts, proxy, default, xampp, ssl and ajp. ServerRoot and htdocs are under XAMPP2; installed HTTPS vhost is *:443 with the same htdocs. Parsed modules include authz_core, authz_host, access_compat, php, rewrite, proxy, proxy_ajp and ssl. RemoteIP was not listed in the parsed module selection. Global root denies and the htdocs rule permits overrides and grants access. The PHP handler is configured by the XAMPP include. This does not identify the live process's loaded configuration or live rule merging.

### 10. Existing endpoint assessment

The installed dashboard PHP information file is rooted under htdocs and is not proven loopback-only. The prior authenticated phpMyAdmin Home page reports PHP 8.4.27 and four modules but lacks remaining evidence. Its PHP information feature was not accessed or enabled. The Apache info/status handlers do not provide the required PHP metadata. No existing safe complete route was established.

### 11. Selected diagnostic approach

No mechanism was selected for deployment. Conditional design is a dedicated unique route outside unrelated applications, with an Apache deny-by-default boundary explicitly restricting client peers to loopback, independent checks for immediate peer identity, no trust of supplied forwarding headers, and a metadata-free marker first. Validate both IPv4 and IPv6 and all relevant aliases/hosts before creating PHP. No location or URL was reserved.

### 12. Rejected alternatives and reasons

Existing dashboard unrestricted metadata, phpMyAdmin information feature, separate PHP server, and independently launched Apache were excluded. A localhost URL, random name, PHP peer check, and a filesystem .htaccess file alone cannot establish isolation. No per-directory or main-config alternative was assumed safe without live topology evidence.

### 13. Existing application impact assessment

Apache is a shared service. A service interruption could interrupt unrelated requests and sessions on all mapped sites. No changes or service interruption occurred. The current service manager/launch model must be known to estimate duration and define exact activation and restoration commands.

### 14. Project SHA-256 baseline

Initial manifest timestamp 2026-12-07T03:17:29.0330075+06:00. There were 148 files including hidden workspace configuration. Of these, 139 were outside the nine authorized documentation edits.

| Project path | Initial bytes | Initial SHA-256 | Scope |
|---|---:|---|---|
| `.vscode/settings.json` | 842 | `81CE0D290FFB1395670C3CE05A6867A921D141AB57DDD033C5D5CB2A195A81D4` | Protected |
| `AGENTS.md` | 8898 | `29C61EE2EE9890AE5AF673E972C197BA775EF41529D7D65664E3C96925925C32` | Protected |
| `CHANGELOG.md` | 7187 | `4F3A6CA8956F695243151BFACEFF29BEDF76F0391E64DDC5344B2C3A63AA1DB5` | Authorized documentation |
| `README.md` | 6948 | `3066E0569AD4EE9AFD1410D105E6A566F39CE0343250DAB15197B44D4586E77E` | Protected |
| `docs/DECISION_REGISTER.md` | 36314 | `5683AB6BE7B11A30AB9EE65FF819CEAA9DFBDE03B613905FE741B527E596F25E` | Authorized documentation |
| `docs/ENVIRONMENT_SETUP.md` | 14842 | `81A8228C963C20E832CBAEEC60110CA7A32F41C3A91465A4F1278B00455FAE23` | Authorized documentation |
| `docs/KNOWN_ISSUES.md` | 13555 | `2D9EDE8B3893DDDEC75AFC10E80B0DCF12E5D5446AC76D47F2E65BD473D05587` | Authorized documentation |
| `docs/OPEN_REQUIREMENTS_DECISIONS.md` | 30332 | `F0EA41649E229533935D01F6333F91A5193FBEB6B3A5A7FB8E33D06CD6C59843` | Protected |
| `docs/PROJECT_STATUS.md` | 8834 | `82BDC2BA1DFC8ED828999D3442F8EAB2C9D84531E70D3C59DEB42F6C2A4EFB7B` | Authorized documentation |
| `docs/README.md` | 3605 | `99123DD299BB37C5B2BE5844AB4A68BCEF6D0BDBC852B1924937631C02D97F04` | Protected |
| `docs/REQUIREMENTS_TRACEABILITY_MATRIX.md` | 50019 | `62393A03071B9C14AE2DBFBAE5A1C5EAC7C1CCAF1B594C27ECE4BD54A0480F30` | Protected |
| `docs/SRS.md` | 74727 | `1FB4760C4A95E5F9FC9C35A27DEA9D8509DB23581DA108B7CEF1473BE32B7250` | Protected |
| `docs/USE_CASES.md` | 40075 | `F30D4C2909B9CBBB813031C960CDCBA0DE8B4FE26518AD56D462068C83B69C8C` | Protected |
| `docs/architecture/ARCHITECTURE_TRACEABILITY.md` | 31380 | `AE91159A817ACBF2EA157FD4990547CB4F4BC65CC45E058325A08C48C667D227` | Protected |
| `docs/architecture/DEPLOYMENT_ARCHITECTURE.md` | 6261 | `6C9892151DE0C39E7D0F7ACFB5F9B1F07FC024931B2B0158640798C52142FDBE` | Protected |
| `docs/architecture/LICENSING_ARCHITECTURE.md` | 7670 | `F116FA493ECB6B8E2B364DFB6910D19325555BBD620C8A9E15F28D4CA2A3DCC1` | Protected |
| `docs/architecture/MODULE_ARCHITECTURE.md` | 15001 | `4BA1B1ED2256FA34D59973034F4950DDAE118E7AAD4AF7E1D9DB33A2C43C1D60` | Protected |
| `docs/architecture/README.md` | 1612 | `E7AFDCD0B2EDD18F51BC8842989869951155AB4EFCF9A05B63BF957107741DE5` | Protected |
| `docs/architecture/SECURITY_ARCHITECTURE.md` | 6650 | `64CB3DA1383D77EACDE3364DB5FB0AF4A5FED5F30B5AEAC7C709369AB7B37196` | Protected |
| `docs/architecture/SYSTEM_ARCHITECTURE.md` | 15011 | `50448B1CE0E7185D809C3060900FD79B6BC90849FE45096985E1F2632165967D` | Protected |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE.md` | 2511 | `3B8943D087DA289E75BB6226B42C706A72BE5424DAB0567DBE47FD6E351D75E5` | Protected |
| `docs/architecture/plugins/PLUGIN_ARCHITECTURE_TRACEABILITY.md` | 30168 | `7F819EED24A48F2B121428BEB04C344B4BD67527405EC5AAE4A9554285739AE3` | Protected |
| `docs/architecture/plugins/PLUGIN_AUTHORIZATION_AND_SCOPES.md` | 2228 | `4BDBF2FA842473B7E36755915910A57128BC10C3DCBEB1FFD7DA2F4C479C4723` | Protected |
| `docs/architecture/plugins/PLUGIN_CRUD_AND_UI_INTEGRATION.md` | 1590 | `2D7BC915A174FA6764ECC5813DC6DC5F8E20E140E71FB9FA1E3A1BB9E1558ACD` | Protected |
| `docs/architecture/plugins/PLUGIN_DATABASE_AND_MIGRATIONS.md` | 2528 | `5B5C32A92F249E36E191307CDE416E74F5839A3AA87438039ADFC42070AFB9BB` | Protected |
| `docs/architecture/plugins/PLUGIN_DEPENDENCY_AND_COMPATIBILITY.md` | 2344 | `77ED3606D2A4EAE12CC8B2B296202EE9F546AC4C4ECF9E8542ABD1923C642BE5` | Protected |
| `docs/architecture/plugins/PLUGIN_DEVELOPMENT_AND_DISTRIBUTION_GUIDE.md` | 3844 | `6311B87F57B8FE8D73AAD381E0D34F83E7DC69406DFDC8F999968F39CE4B3691` | Protected |
| `docs/architecture/plugins/PLUGIN_EVENTS_HOOKS_AND_SERVICES.md` | 1932 | `A35559BEA3A5A3686CA6F0558013C5A3C5A11266E0EC90CD5A72B05EFFC1970C` | Protected |
| `docs/architecture/plugins/PLUGIN_EXTENSION_CONTRACTS.md` | 7072 | `E1DC8569B2920D8B6DAE876444D46D66D9B7A0BCB3D674AD8AC0C4E039799A8F` | Protected |
| `docs/architecture/plugins/PLUGIN_FRONTEND_INTEGRATION.md` | 3119 | `01B40D804AE713575E7F1B7C5B9A236CEFB0B28921451654AAFD9D973A74304C` | Protected |
| `docs/architecture/plugins/PLUGIN_INSTALLATION_AND_ACTIVATION.md` | 3872 | `DBDAB31D00A65122E5872BA6CA00625373EF2F0918F108DA922346A1C81FD6EB` | Protected |
| `docs/architecture/plugins/PLUGIN_LICENSING_AND_ENTITLEMENTS.md` | 5005 | `E5AD02F7B78FD369EE588271E3BFA97F8135E637950B252716544D20B82303A3` | Protected |
| `docs/architecture/plugins/PLUGIN_LIFECYCLE.md` | 8925 | `33192BA44061E52C7BFBD0909525FEED5EB52B10AE44D029378E593EDA7FFB40` | Protected |
| `docs/architecture/plugins/PLUGIN_PACKAGE_SECURITY.md` | 2225 | `5B1F58C1E47434063D4ADD85BB65639413C9698C89D6D3EDD2B392FE9E6EF274` | Protected |
| `docs/architecture/plugins/PLUGIN_REGISTRY_AND_DISCOVERY.md` | 4254 | `F7A3CA909395CE3792D6136450CBA1FAA137E6F17829D1CCE82AF21A4172D952` | Protected |
| `docs/architecture/plugins/PLUGIN_STRUCTURE_AND_MANIFEST.md` | 4102 | `87038C61F4CDAC9A272D9EA44B0F6757F3BFDBB64BEB31EED344A1C8F7E5D437` | Protected |
| `docs/architecture/plugins/PLUGIN_UNINSTALL_AND_RETENTION.md` | 1674 | `07F369DC1AC297B038B6D065DC98C4F23DFC0B77987BCF7FC9BB8156300D8E65` | Protected |
| `docs/architecture/plugins/PLUGIN_UPDATE_AND_RECOVERY.md` | 2297 | `0765B4E6340CB568192DA22239927038989D610E3E93526438393EFB1C991D8B` | Protected |
| `docs/architecture/plugins/PLUGIN_VALIDATION_AND_OPEN_DECISIONS.md` | 46769 | `961391EB21B2C9CED89443FA52165E4C718CBDBF76BA6205784BD647D1A46010` | Protected |
| `docs/architecture/plugins/README.md` | 2353 | `09730B8B5944872EF03F7EAFD033ABC4A3495BF7F0419724520A0A24E0F29431` | Protected |
| `docs/architecture/spa/ADMIN_LAYOUT_AND_DESIGN_SYSTEM.md` | 1632 | `E6D73FA13FDD2941E52B28EB3A4986AD69C7AEC7F569C7D85F0E5A4C2BFC5065` | Protected |
| `docs/architecture/spa/CRUD_FRONTEND_ARCHITECTURE.md` | 1721 | `53FB8A2DF1D29A3B7D1368675ADBA68A37AA8F2C55A03600114A5BEFA49737C6` | Protected |
| `docs/architecture/spa/DYNAMIC_FRONTEND_POC_SPECIFICATION.md` | 52522 | `7378907DD685F2807FA8C5DF8F8CBB8BC8BFFD180F70D434BD4974F7AD07A045` | Protected |
| `docs/architecture/spa/DYNAMIC_MENU_AND_NAVIGATION.md` | 1543 | `BB5B1E9DBE413AD0297F97F0889ED26A9D1179214FFA6CAD6E44B094F6757150` | Protected |
| `docs/architecture/spa/DYNAMIC_PLUGIN_FRONTEND_ARCHITECTURE.md` | 2464 | `DCE711D069A5A5E118DC1D3411B6E2C7F25BFC5C6377DBE66E764A22B2D11122` | Protected |
| `docs/architecture/spa/FORMS_TABLES_AND_USER_INTERACTIONS.md` | 2211 | `0552BFA2D405D95F8FD4BCB2ABA97B87AB25D2743EF2AAE7481E47C812166F6D` | Protected |
| `docs/architecture/spa/FRONTEND_ACCESSIBILITY_LOCALIZATION_AND_PERFORMANCE.md` | 1589 | `7FDBF68F6AB7A96462EA565B9EA009C2CA390181DF8A9664A76B79EC2BD1AD21` | Protected |
| `docs/architecture/spa/FRONTEND_ASSET_MANIFEST_AND_PUBLICATION.md` | 1727 | `54D4C2097017FED9002C7967696801B2F16538847F455065FCCD7C2A95705803` | Protected |
| `docs/architecture/spa/FRONTEND_ASSET_VERSIONING_AND_CACHE.md` | 1722 | `278666B6E5DEB724D0632135D16E276C61E64BE18121A5191A946A3F061790C4` | Protected |
| `docs/architecture/spa/FRONTEND_AUTHORIZATION_SCOPES_AND_LICENSING.md` | 2510 | `8D0EF8D909220EA537F1BA8F6EF5EE7E7AA5B5EFF968F3FD794FC033EDCD5F7A` | Protected |
| `docs/architecture/spa/FRONTEND_DEVELOPMENT_AND_DEPLOYMENT.md` | 2243 | `F66C979AD7DF63312AE4DFC31B322440A73B38BF3CD485E1F41AD30E88B38E7C` | Protected |
| `docs/architecture/spa/FRONTEND_ERROR_HANDLING_AND_RECOVERY.md` | 2396 | `167D45C13FF1FEC7167E2F6DB34E620BFB7EF0571374D152C2023BB77ADF87B7` | Protected |
| `docs/architecture/spa/FRONTEND_SECURITY_ARCHITECTURE.md` | 2585 | `66A523C36DFABC6E4F49EF9915FEC54B1CB7B2CE80DBDD367F0B130347809D8E` | Protected |
| `docs/architecture/spa/FRONTEND_STATE_AND_SESSION_ARCHITECTURE.md` | 1653 | `532C958241E5956D1577D3BF8CE505FF5CC464DA904B91BB4557482B4880762F` | Protected |
| `docs/architecture/spa/FRONTEND_STRUCTURE_AND_CONTRACTS.md` | 1710 | `A9F131FD78BF58F564FA2795126301FB06022479A99BDAF5A79E807A654D752D` | Protected |
| `docs/architecture/spa/INERTIA_NAVIGATION_AND_PAGE_RESOLUTION.md` | 2229 | `7836B11CB11FCEA9570061837A73EE3F9EBBC37BDAF61ECB6275026AE1CB781A` | Protected |
| `docs/architecture/spa/README.md` | 2730 | `471F1EC9952F644AA982F026F55A737B75523FFD3F9B4AAC04CBB89F3B794B8D` | Protected |
| `docs/architecture/spa/SHARED_COMPONENT_ARCHITECTURE.md` | 1259 | `D2355DBB189B2F63591B827E4C50F0AA45BA44A47F64D382F93A4A1F8CF66E34` | Protected |
| `docs/architecture/spa/SHARED_VUE_RUNTIME_AND_FRONTEND_SDK.md` | 1477 | `AF8D2A78867B568E9CF31DC05BAE81C70C443783E94F090E464C4B263BA16E45` | Protected |
| `docs/architecture/spa/SPA_ARCHITECTURE.md` | 2480 | `A07FED618245B96FAEDA28B070EC0C2D18FD61133936F71468B0BFF2ADAB7A9A` | Protected |
| `docs/architecture/spa/SPA_ARCHITECTURE_TRACEABILITY.md` | 63619 | `F00EFE7E2B744E037F555298A6053333D3EA3CE650DEF6CD9D2BE6971C193FFC` | Protected |
| `docs/architecture/spa/SPA_VALIDATION_AND_OPEN_DECISIONS.md` | 133410 | `A49526CEDFDA1A11FBEB24B02F37FE46B655A65594F716C8FA881315607491B3` | Protected |
| `docs/database/BRANCH_MANAGEMENT_DATA_MODEL.md` | 2058 | `852DEE41D32548ACD56FD290A6751C57FB3A62E93E8AC285ADB755294F8E047C` | Protected |
| `docs/database/CONCEPTUAL_DATA_MODEL.md` | 1792 | `0755869E2F3593DA74743D9B21FD250035FD15F3816B8DF75826AFF56AE754CA` | Protected |
| `docs/database/DATABASE_ARCHITECTURE.md` | 5493 | `89016222976A2ED32E5E267696F4DF93AA5EBCF210FAF8C11677D7144678A4E1` | Protected |
| `docs/database/DATABASE_CONSTRAINTS_AND_INDEXES.md` | 4116 | `16370A6D3429D4E9EB4CE768FDA9BF5F11B8AF7ED40FE5FF012C4274AB173C1B` | Protected |
| `docs/database/DATABASE_ERD.md` | 8939 | `137E54089A07A57F401EFC2A41FFAB016D85334FF267EC1E4D01811ADF7383AB` | Protected |
| `docs/database/DATABASE_MIGRATION_PLAN.md` | 1507 | `A25E587960BEF14381ED61D17584B84306DC934AE292E6AD332080E9D971C41F` | Protected |
| `docs/database/DATABASE_OPEN_DESIGN_DECISIONS.md` | 3580 | `ACD0AA916DF9DF978599B2D44EA3D6E34C9C9F393D01F2D0F39E9BADE6D9D757` | Protected |
| `docs/database/DATABASE_SECURITY_AND_GOVERNANCE.md` | 1858 | `85D8CD9B4E36C3FDF1E4D5DD70D670F8FDD3020CF71EFCEFF782549E860D7AE2` | Protected |
| `docs/database/DATABASE_TRACEABILITY_MATRIX.md` | 30671 | `0DCBAADF80918D3792B8AE03BCE6EAF161C80D994305F01EB8748334CE1063EF` | Protected |
| `docs/database/DATABASE_TRANSACTION_DESIGN.md` | 4229 | `78EB6C97BBC524210674B0329835A9F112F268520A2DA7522BED9620474A951F` | Protected |
| `docs/database/DATABASE_VALIDATION_PLAN.md` | 4356 | `5FEAFA51CDC8BD132B29AAA8C32FFEDB4FF179CEC061AB97F2F2529604E5C849` | Protected |
| `docs/database/DATA_DICTIONARY.md` | 81870 | `07730A4CDA1F61ED1946DEFBDFF87646A52DA8C19A1D13F8F48EE5AC5D59BFE0` | Protected |
| `docs/database/LICENSING_DATA_MODEL.md` | 4092 | `1B58F19C54CB76DA36076A737FAAF81A34B1E71710AFE909C547E894F693D7A6` | Protected |
| `docs/database/LOGICAL_DATA_MODEL.md` | 3526 | `C2E5BF494E07DA6CE53EA913A944F83D49770F83D47B899BB8C48E12F61DFE3C` | Protected |
| `docs/database/PLUGIN_DATABASE_ARCHITECTURE.md` | 1551 | `81F914D34D9A9D480F229C04FDB49672B477D65BA57DB5FCE43164418D7EA083` | Protected |
| `docs/database/README.md` | 1630 | `744FEAE57F22C5C7FA6545BEE77705EC214ECAD484BA3054C41F48BC12AEDF0B` | Protected |
| `docs/plugins/BRANCH_MANAGEMENT_SRS.md` | 14685 | `DBFBA47DDFB4879F041231504D32E0D532B3DEEA68667F64EFAD59ADD9875F3C` | Protected |
| `docs/roadmap/ARCHITECTURE_AND_DECISION_TRACEABILITY.md` | 11679 | `B14FD7350EA64E48510A5CDB37A6ADB1F73DF6D48BE95F04F0D976ECD1B13847` | Protected |
| `docs/roadmap/COMMERCIAL_LICENSING_IMPLEMENTATION_PLAN.md` | 2174 | `7523F562BF9D884B999FF30A2B2A6985C530711D1BF8CA922A0BBB358B419ACB` | Protected |
| `docs/roadmap/CRITICAL_PATH_AND_BLOCKER_ANALYSIS.md` | 1645 | `27F7D4096957F36725525EF158E2BCD7E95C7C807AA7D4724D6E3F14A8F63613` | Protected |
| `docs/roadmap/DATABASE_IMPLEMENTATION_PLAN.md` | 2336 | `18E13691BBE4D0FF62233B63208F5EE97A0649294F712941A7FEB5EE6785DFB1` | Protected |
| `docs/roadmap/DEVELOPMENT_WORKFLOW_AND_CHANGE_CONTROL.md` | 2501 | `03BBEBB94F579D813D68873BE4C9F9C4017CE90D56321C1E06D63CEFB7B9EBF5` | Protected |
| `docs/roadmap/ENV_01_R1_VALIDATION_AND_SYNCHRONIZATION_REPORT.md` | 58486 | `C6E077764158A45BD7C9E12FE7C8A2A57EFF912FBC510EF15DEC00BD7E4D059C` | Protected |
| `docs/roadmap/ENV_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 65645 | `7553F9F9EF5CD94375AF23BFB01A1F26F4C0C3850CDE5D3F66A70F1DE62A8584` | Protected |
| `docs/roadmap/IMPLEMENTATION_SEQUENCE.md` | 1157 | `0A1116ECA41965D75C89B23FF99DC73AFF25A74E87387E823B7AEC4FABF0ECD5` | Protected |
| `docs/roadmap/MASTER_DEVELOPMENT_ROADMAP.md` | 2640 | `0E2DBDAEA29E6B7E0FAB556C77301762DB9AF2C598390B5C02D5B5577F1D6729` | Protected |
| `docs/roadmap/OPEN_DECISION_RESOLUTION_PLAN.md` | 7547 | `7AE93EC1F8828EFF2EDAF7251BB3130DFB815BE7FFAB89534316A9D872C13D2B` | Protected |
| `docs/roadmap/PLUGIN_AND_FRONTEND_IMPLEMENTATION_PLAN.md` | 3349 | `63C807FA4B9D4332F9683D1139ADC1EA68F9863D2126F30BB248A7245890ABE6` | Protected |
| `docs/roadmap/PRE_01_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 265268 | `6E973801BB4360F1B30365BEE33C946671636DCA8CCD1D809473CA9FC46DF521` | Authorized documentation |
| `docs/roadmap/PRE_INSTALLATION_READINESS_PLAN.md` | 2585 | `386825C228869B43EEFFA55B84E81DEB3C0C33FE5FE3D7D4ADE9912BE6FBAF16` | Protected |
| `docs/roadmap/PSD_009_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 85249 | `DC2E7FA13E50F885B6396C339BBD0C70F54375FA9741B3B554B4DE789C94172E` | Protected |
| `docs/roadmap/PSD_010_HANDOFF_AND_AUTHORIZATION_CHECKLIST.md` | 2130 | `0F168B17A40433BDF5FAF828EA8569983B1FEFA49C416E23E96669C4EA97146E` | Protected |
| `docs/roadmap/QUALITY_GATES_AND_DEFINITION_OF_DONE.md` | 5557 | `ACA77456C4DB3FB29702FE983CB0BDDA1EE742576053C5E8080F696819AD5441` | Protected |
| `docs/roadmap/README.md` | 3162 | `4D4CE6142ECC9EB58BF63CC5B2348A7B8515E611C5952CB80D226673D6575547` | Authorized documentation |
| `docs/roadmap/RELEASE_AND_MILESTONE_PLAN.md` | 5435 | `2609E27795F6A626A14F7F32DF2AE8409CCF862FA2D48E23A2C3FC8423A6CF25` | Protected |
| `docs/roadmap/REQUIREMENTS_TO_TASK_TRACEABILITY.md` | 44658 | `F858ACB9729866576861E44B1529A7C2A919B6EC4A62C43E18F8CB08F1D2C560` | Protected |
| `docs/roadmap/REVIEW_FINDINGS_RESOLUTION_PLAN.md` | 9408 | `62DA3C6398A93915C08CB6CE9514E893CF563FFFA76EFCBEA0D81F5E78E9B216` | Authorized documentation |
| `docs/roadmap/RISK_DEPENDENCY_AND_RELEASE_READINESS_REGISTER.md` | 5978 | `4B0BDAB3495DD4C8470B3489F32ACEAEB7B9F0BA9816D1224E2A07F81A30DE96` | Protected |
| `docs/roadmap/SECURITY_IMPLEMENTATION_ROADMAP.md` | 35199 | `2D3F3824FFE871B045C2A8245C5D443A4D3F729D2C1F838F1FB2B9E6E4E44FF3` | Protected |
| `docs/roadmap/STANDARDS_TO_TASK_TRACEABILITY.md` | 17694 | `F0255AB34B1DA7D0815F76B3E28A690CE60CBC31847C6DFE09D56A8CBF3C9355` | Protected |
| `docs/roadmap/TASK_DEPENDENCY_MATRIX.md` | 4096 | `A4CE93AA5560921DF9599F384A05480B45EF5CAA94B8E5C69C2E27F2F05E35E0` | Protected |
| `docs/roadmap/TASK_REGISTER.md` | 210613 | `549F307A0C2565B3AB21911F5C678548045DE67C4C9FF345187A126273F4501C` | Authorized documentation |
| `docs/roadmap/TESTING_AND_VALIDATION_ROADMAP.md` | 27113 | `CC91D5417C49B5EB433D10868D7089190EDE1CB0DD38D56B7D3A4B355DB1EF48` | Protected |
| `docs/roadmap/WORK_BREAKDOWN_STRUCTURE.md` | 7260 | `C5C140F87A6B8F7186B80A60CF3296E9611C9CE011F5C0E840308FFEC7819379` | Protected |
| `docs/security/PROTECTED_ASSETS_AND_TRUST_BOUNDARIES.md` | 12524 | `B62C141384B8A366DB85F6332DACE5B654AA204E0CAFFB29B8BCF35ECDDA0479` | Protected |
| `docs/security/PSD_008_VALIDATION_AND_IMPLEMENTATION_REPORT.md` | 107171 | `915D8951D32A5BEC4CE174D4A60E9F2C281624CCE321EDE08FCEE0579E66B54A` | Protected |
| `docs/security/README.md` | 849 | `AF66FAE09EE5AE3F2874A66A93D36855E64932A35741E4CA2BBFAC6D97FE7E32` | Protected |
| `docs/security/SECURITY_CONTROL_AND_VERIFICATION_MATRIX.md` | 58025 | `263B0667E7098883CCB56BB321728D94A976C9C12F250D57F081C5B68B87A581` | Protected |
| `docs/security/SECURITY_OPEN_DECISIONS.md` | 2783 | `D7F022ACF5292860FE6745882B1D7AC86205C5845F57D280542C3E108321477D` | Protected |
| `docs/security/SECURITY_RISK_REGISTER.md` | 7890 | `BAE37F267E5850B2502776A8E5C530AD88D1E246E8A84EF9BF8553856D57022E` | Protected |
| `docs/security/THREAT_MODEL.md` | 6908 | `059D7846BF9D681E835F4466F24569C6FC959C82F0D86EE3F4628DEB37B63677` | Protected |
| `docs/security/THREAT_SCENARIO_REGISTER.md` | 316220 | `418D5AF288E1B06D7ED8D34094D557CB64B293494D369E4E324879306ECD848C` | Protected |
| `docs/standards/AI_AGENT_AND_CHANGE_MANAGEMENT_STANDARDS.md` | 1856 | `495204A050C247D1B1D5621E105E68B8A88D5ADB0177FAB36B166A35B5E73DF7` | Protected |
| `docs/standards/APPLICATION_SECURITY_STANDARDS.md` | 1647 | `570061250B58F476F0625E05DDCB7FC91D20B9D593F46E467B9F950911092EF5` | Protected |
| `docs/standards/AUTHENTICATION_AND_SESSION_SECURITY.md` | 1882 | `7CCBD9BBA2C17B5D05559F6B94A6D1EF44519735AC53961A064D58712D158611` | Protected |
| `docs/standards/AUTHORIZATION_AND_SCOPE_SECURITY.md` | 2060 | `B37CE7E887E60999701557E26FFC30523F8288DA42C00AB41EB964FD58ABAE15` | Protected |
| `docs/standards/BACKUP_RECOVERY_AND_INCIDENT_STANDARDS.md` | 1365 | `B70EBB4AB76D6152B3B06BA6E534A08E78605299732CDEB818F2BF679AE73C42` | Protected |
| `docs/standards/CODE_COMMENTS_AND_DOCUMENTATION.md` | 1988 | `5465CD5C9842F054DC02E1D04FE7168561FEEB38976C4DE54484F91720E7D691` | Protected |
| `docs/standards/CODE_ORGANIZATION_AND_NAMING.md` | 1596 | `991BEAA1AE569F0EF4884FB272162782D47594D6F80C11AF70DE0216E537FF06` | Protected |
| `docs/standards/CODE_REVIEW_AND_QUALITY_GATES.md` | 1907 | `585C36EA0716F592A0CAE6F9E89B95D3C3E6A789693209B441482FAEA9D6DEF7` | Protected |
| `docs/standards/COMMERCIAL_LICENSING_SECURITY.md` | 2562 | `4DBFA56E8A53A95B64FE586DFFA12871CC55D37CCDF982F2B8C78B1F381A6FE5` | Protected |
| `docs/standards/DATABASE_CODING_STANDARDS.md` | 1663 | `12F71AE4ABBEF94A6D597B130FEC9DB03080823C75DF28C36613182E80A8C811` | Protected |
| `docs/standards/DATABASE_TRANSACTION_AND_MIGRATION_STANDARDS.md` | 2072 | `E04481F4AFA9157DE9522D3203E578E276BED15ABD9E19228FB78125A0F4908C` | Protected |
| `docs/standards/DATA_PROTECTION_AND_RETENTION_STANDARDS.md` | 1257 | `4D72E6535FAD929F3B269A46D1774F857F4B4F6D7BD763DD66FDA7A456C8ADF2` | Protected |
| `docs/standards/DEPENDENCY_AND_SUPPLY_CHAIN_SECURITY.md` | 1323 | `210D2BCC302482A7A953ED0B8ECD6EBE0083B00A87A692A43F00154B12BE55EF` | Protected |
| `docs/standards/DEPLOYMENT_AND_ENVIRONMENT_SECURITY.md` | 1834 | `2A74F39B6F16D51328F69855615A3C879B5C17523F0610D4461C91C56AD0A243` | Protected |
| `docs/standards/ENGINEERING_STANDARDS.md` | 1596 | `4CBF314B4FEDC4010E2E9E9A3FC6DC808B964BAF9631D9968A61769DF1A54835` | Protected |
| `docs/standards/ENTITLEMENT_AND_BUSINESS_RULE_SECURITY.md` | 1608 | `0977603D22C9DA21F95B21707FE46B96C26B721B1313566BEBD04C381AD1FE43` | Protected |
| `docs/standards/FILE_API_AND_INTEGRATION_SECURITY.md` | 1947 | `AE7D7FCB817DF3A4F391FB9CDC83766A451F9836F1E4E818D43E0AB22B1D293E` | Protected |
| `docs/standards/FRONTEND_SECURITY_STANDARDS.md` | 1994 | `BA79971A709829F8A0ABC977BAB31EB859EF5294CBA265472A935545B621F236` | Protected |
| `docs/standards/HTML_CSS_AND_BOOTSTRAP_STANDARDS.md` | 1495 | `E13B707C6BD550B280D91D8DBD089C7F2ED8716E6E5A41EF99EFD170D5576D48` | Protected |
| `docs/standards/INERTIA_AND_FRONTEND_STANDARDS.md` | 1686 | `4E84F4D3EE702C60A4C62C50BA4C473F22A54D39E9887062508F42913641162A` | Protected |
| `docs/standards/JAVASCRIPT_CODING_STANDARDS.md` | 1195 | `23D7DD48BDCC633C3875B049C2A97DA10DF6B3D7F31160C21831EA7921528760` | Protected |
| `docs/standards/LARAVEL_CODING_STANDARDS.md` | 3067 | `C26082E41D79159592CB4444B5BB2F694773569546B854374C29182048BB0384` | Protected |
| `docs/standards/PHP_CODING_STANDARDS.md` | 1962 | `83C17394D81855AEDA3808A1D2FEB9CA3E9A2906D47B4ED5711B81F04CC246D4` | Protected |
| `docs/standards/PLUGIN_DEVELOPMENT_STANDARDS.md` | 1743 | `326C11CD8F72862384D33E000AD9F2F5CE37418CB5F362777D8C21A9EC3CADD2` | Protected |
| `docs/standards/PLUGIN_PACKAGE_AND_LIFECYCLE_SECURITY.md` | 2535 | `FE78CBB3CAAED3C5E07F908A3A20909B481EA5094A33839806C4AEBD12DCF470` | Protected |
| `docs/standards/README.md` | 16503 | `0921380C0408C4210F2BEE099E348770D5D0047E88BA7DA4FE99FEB7F56CDCE0` | Protected |
| `docs/standards/SECRETS_LOGGING_AND_AUDIT_STANDARDS.md` | 1642 | `4CB74F7F1E3C16E9A4D0CE7379E26C04ECF8E9F12AF464222E31CD2376D24F72` | Protected |
| `docs/standards/STANDARDS_TRACEABILITY_MATRIX.md` | 73857 | `11F15D6F6DCFAAF076FF5A941648586E711F1D6AC0FADEE8A837CDDFF87FDF41` | Protected |
| `docs/standards/TESTING_AND_SECURITY_VERIFICATION_STANDARDS.md` | 2032 | `A87275A79496C050726E02D6C5B7EAD5A182E8743BBEA38CFBE7C56674B10B69` | Protected |
| `docs/standards/VUE_CODING_STANDARDS.md` | 1482 | `E703FD5EBE9312EAA3A7C58D5B08AEC76DDB8EE0435656BE24159D4837865269` | Protected |
| `scripts/composer.ps1` | 1143 | `C47AD069D81346A98A4EB10D341BE424913E995DA5FB306A0E464187F1CC1BD4` | Protected |
| `scripts/php.ps1` | 437 | `9F6FDBD4119569A70F6D67365EE1D904DFB0C9C74FCC70BBE90E95B9FCC6F6BD` | Protected |
| `scripts/psd-env.ps1` | 2707 | `1B279D2EE65FBD65AEA1A1228B8932BF160D4B9E574C88C23CDAE5B8ABF35C66` | Protected |
| `scripts/verify-environment.ps1` | 17897 | `B776C99DE97FD625F241B3BB8DFBD10C14ADAA84B4FD8679F112BC8F9A98340E` | Protected |

### 15. External SHA-256 baseline

Scoped external selection includes parsed config includes, PHP modules and INI, relevant phpMyAdmin config/endpoint hashes, MariaDB config, protected XAMPP1 selections and Windows hosts. Paths and digest values are recorded below. No configuration contents, credentials or database files were captured.

| Scoped external path | Initial and final SHA-256 |
|---|---|
| `C:/newserver/xampp1/apache/bin/httpd.exe` | `7BD994AE100F079C7C2E36414EC40C059B38D440F0C48E89C0946896C8B0AEEA` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-vhosts.conf` | `EE7665372F19F36E768F24B028CDECBC8D86C69AE79F96281D771CF58AB508B4` |
| `C:/newserver/xampp1/apache/conf/extra/httpd-xampp.conf` | `43092484C1B57D38C36A18AECEE0A5BC2DA34A0745008B8BCCDAA3A617B686E0` |
| `C:/newserver/xampp1/apache/conf/httpd.conf` | `D12C5BEC106D066191C7DC12CFB53FEDF5B02E7ECD2D2828BD528E78A38FA9B3` |
| `C:/newserver/xampp1/mysql/bin/my.ini` | `08494D6959F4D5CFBAA70754D0315F7F95BFD060E77512E5057BAE8B15D7DE02` |
| `C:/newserver/xampp1/mysql/bin/mysql.exe` | `A60D3CBC24984E3C1C5DEE3726ABC685EC6FFF58BCE3FBD763F9261C652FB73D` |
| `C:/newserver/xampp1/mysql/bin/mysqld.exe` | `EE6380DB7277E0A4EBE0FF255EDD846EB3B4EE604804CF5DB3BDDE1BE44B7E8A` |
| `C:/newserver/xampp1/php/php.exe` | `5C4299B797C300801081A1DA3E902023F5B7E4C33E638009BFAEFC863B736866` |
| `C:/newserver/xampp1/php/php.ini` | `0EE3359E19D383A71EBB834288EA06732ACBD3C7B7C0D7CF960B7520228C783D` |
| `C:/newserver/xampp2/apache/bin/httpd.exe` | `24D8F83023ECB36A9917C31BB74DF309B2E3643FC65CB35324CA90AF1417D696` |
| `C:/newserver/xampp2/apache/bin/libssl-3-x64.dll` | `1E6882101FD96A1D96D3AABE8A7C092AD42EF0D518987B8454C160444AE672AC` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-ajp.conf` | `7C8B8CF002BDE5589D345A288ECC8947BB2CF10C93CAEFD96B6EBDA489182102` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-autoindex.conf` | `1969B4097603DEC07B83BE4DEB6AD39B77CB562C920378F71CEC8F1F3974C2AB` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-default.conf` | `CB69FDE125E1651EE8A782CB968F3135EF1D3A94FDD2E658523AAB876623E720` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-info.conf` | `51F08A43552121BEF1554D9DF02E98AB225BB67E043ECC51CC923F3B78989B7F` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-languages.conf` | `1C707020337FC20B0AF916A0617D6D264BB62DC5880B4D29671C4B7F694A530A` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-mpm.conf` | `B3C5972A0B6D5D3B70E5BCD0287501CA5C87D19AE5F7E0370773104B3F97E554` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-proxy.conf` | `756EC28A764E075A8DFDF18610FBCEB948C1A101F765192F84F4C93B26DFCC08` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-ssl.conf` | `C32F7DF098030367EF9934F9BAB31D96E9F56B761182A5479563216A67E528D7` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-userdir.conf` | `BC1141AC7BD5FC4851859305676C62F81BD7194C8757042CA1FF08E4D074D300` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-vhosts.conf` | `051E17AD3225001C77494AA88DFBE833C944E6ED0A65450A56E1B5699AC0CE3F` |
| `C:/newserver/xampp2/apache/conf/extra/httpd-xampp.conf` | `768EA1B075FA7F61DB3FAFC30B3CF0D13DD96D640FB831C34630CE1B07420D2F` |
| `C:/newserver/xampp2/apache/conf/httpd.conf` | `D4FD5AB28E9FAF90B117D3AABA12316B9E6E93C818E8D1611FB4B89CAE1538A7` |
| `C:/newserver/xampp2/htdocs/dashboard/phpinfo.php` | `F9D379AA781708BB4F8A961D7A9A2679F2880F9135EC708990DB889B26085053` |
| `C:/newserver/xampp2/mysql/bin/my.ini` | `72825B495B35B768EB370E1AA20F8EA5DDFD1259C2796C8118B4EF6CEB70BBE9` |
| `C:/newserver/xampp2/mysql/bin/mysql.exe` | `FAB7BC62528775096324F493AC1E1EF82B59D1A7B365B36D2E2EAAD1D07C40E9` |
| `C:/newserver/xampp2/mysql/bin/mysqld.exe` | `0EB36804D9B4EE1F8EF42E20510D130F8EE73F078A331E218DB7A2EBD3170032` |
| `C:/newserver/xampp2/php/php.exe` | `607E8D59868CF7656E232C58105CF765FD2014DB347EB28E300BD97E64BA0374` |
| `C:/newserver/xampp2/php/php.ini` | `CAD7904D9B494252B5ABCECA32BA66EFAD18083BEF1E1A99A180003DCC4BBD9C` |
| `C:/newserver/xampp2/php/php8apache2_4.dll` | `810153AD00FAA47D98FCC4CE4BC5E7A82214ADAA2A231AF2971F2E355BF67534` |
| `C:/newserver/xampp2/phpMyAdmin/config.inc.php` | `CCFDB90E19DFF13C29F4503DB285694B148D096833AE52846704DBDBF469C668` |
| `C:/newserver/xampp2/phpMyAdmin/libraries/config.default.php` | `CD9F83AA7864988086D6B421B0C9F8CA560BD711B5D99D3E2039FAB0C6563E6B` |
| `C:\WINDOWS/System32/drivers/etc/hosts` | `6F1DBA52FB19A7469C7BA4CFBD823523293785BBA65AB9161DDE859BAD9A635B` |

### 16. Backup verification

At 2026-12-07T03:18:08.1955492+06:00, all nine authorized documentation originals were copied to `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-WEB-01-i7mjccarjxi/documentation-backup` and checked against their original SHA-256. Source file attributes were recorded during backup. The directory is outside both XAMPP installations and the parsed document roots and alias scopes. No Apache change was eligible for backup at this gate.

### 17. Rollback plan

Manual documentation rollback: compare current files with saved hashes, preserve intervening owner changes, copy only the affected verified original back, recheck SHA-256. Conditional server procedure after a separately approved design: identify exact candidate config and location, create and verify outside-root backups first, remove any marker/PHP access on interruption, restore exact original bytes, validate syntax, perform only explicitly granted restoration service control and confirm old routing and absence of metadata. The actual Apache restoration sequence remains blocked on current launch context.

### 18. Temporary configuration diff

No diff was prepared or applied. The controlling live -d/-f context, location, applicable override behavior and service manager are unverified. An exact scoped diff can be reviewed only after those facts are known.

### 19. Configuration syntax validation

Installed baseline parsed with exit 0 using `C:\newserver\xampp2\apache\bin\httpd.exe -d C:/newserver/xampp2/apache -f conf/httpd.conf -t -D DUMP_VHOSTS -D DUMP_INCLUDES`. The module dump also exited 0. Neither probe starts, reloads or restarts the service.

### 20. Reload/restart authorization record, if applicable

No service-control authorization provided beyond the original statement reserving it. None requested prematurely or executed. A future sequence, if required, needs explicit activation and restoration approval.

### 21. Gate A decision

**Gate A blocked.** Current target process ownership, listener ownership, active configuration attribution and the test context for loopback isolation could not be proved. Stop before any technical mutation.

### 22. Harmless marker design

No marker created. Future marker must contain fixed harmless text and use the same Apache rule/path context as any subsequent diagnostic.

### 23. Positive isolation test results

Not performed. The narrowly bounded TCP preflight to 127.0.0.1:80 returned an access-permissions exception. No HTTP request or alternative connection path was used.

### 24. Negative isolation test results

Not performed. There was no deployed marker or proven target context. This is a blocker, not evidence of denial.

### 25. IPv4 access-control evidence

Historical owner evidence of IPv4 wildcard is not a verified current binding or loopback restriction. Local IPv4 socket capability was denied.

### 26. IPv6 access-control evidence

Historical owner evidence of IPv6 wildcard is not a verified current binding, isolation rule or result for mapped addresses. No IPv6 requests made.

### 27. Alternate mapping assessment

Read-only assessment covered the shared HTTP/HTTPS roots, default SSL vhost, separate phpMyAdmin local alias, CGI PHP alias and /examples AJP proxy. htdocs, PSD, dashboard and phpMyAdmin directory checks showed no reparse point or .htaccess at those inspected paths. No effective bypass exclusion claimed without live route/marker evidence.

### 28. Gate B decision

**Gate B not entered.** No Apache rule established and no authorized positive/negative marker test ran.

### 29. Diagnostic metadata schema

Planned output, not deployed: allowlisted JSON for PHP version/SAPI, loaded INI, safe search/parsed-INI metadata, extension directory, required/feature boolean values, OPcache availability/enablement, minimal server software and execution target. No phpinfo, credentials, database, environment dump, input execution or arbitrary reads.

### 30. Diagnostic execution evidence

No PHP, HTTP or metadata request executed. Prior owner phpMyAdmin evidence remains separate.

### 31. PHP version and SAPI observations

Historical owner authenticated Home panel establishes Apache-served PHP 8.4.27. Actual SAPI was not shown.

### 32. Loaded configuration observations

Actual loaded web INI, configuration search path and additional parsed INIs remain unavailable.

### 33. Extension directory observations

Effective web extension directory remains unverified.

### 34. Required extension matrix

| Extension | Previously verified CLI | Actual web evidence |
|---|---|---|
| ctype | Loaded | Unverified |
| curl | Loaded | Loaded · prior owner phpMyAdmin |
| dom | Loaded | Unverified |
| fileinfo | Loaded | Unverified |
| filter | Loaded | Unverified |
| hash | Loaded | Unverified |
| mbstring | Loaded | Loaded · prior owner phpMyAdmin |
| openssl | Loaded | Unverified |
| pcre | Loaded | Unverified |
| PDO | Loaded | Unverified |
| session | Loaded | Unverified |
| tokenizer | Loaded | Unverified |
| xml | Loaded | Unverified |

### 35. Feature extension matrix

| Extension | Previously verified CLI | Actual web evidence |
|---|---|---|
| zip | Loaded | Unverified |
| gd | Loaded | Unverified |
| sodium | Loaded | Loaded · prior owner phpMyAdmin |
| pdo_mysql | Loaded | Unverified |
| mysqli | Loaded | Loaded · prior owner phpMyAdmin |
| intl | Loaded | Unverified |
| bcmath | Loaded | Unverified |
| exif | Loaded | Unverified |
| pdo_sqlite | Loaded | Unverified |

### 36. OPcache observations

Web OPcache availability and enablement remain unverified. CLI historical observation cannot establish either.

### 37. CLI/web runtime comparison

Historical CLI and web PHP version match. Four common modules known. No live web SAPI, INI, extension directory or OPcache values to compare. No new mismatch established.

### 38. Diagnostic cleanup evidence

No diagnostic or marker created, so no removal was applicable. No temporary technical artifacts remain in the workspace.

### 39. Original configuration restoration evidence

Apache configuration was not changed, so there was nothing to restore. Final scoped external hashes matched baseline.

### 40. Post-restoration runtime evidence

No running Apache change or service action was attempted; no post-restoration runtime test applies.

### 41. Diagnostic absence verification

No temporary URL was created. No post-removal HTTP check applies and no claim is made about existing diagnostic URLs.

### 42. Final project integrity comparison

Final workspace count remains 148. All 139 protected files byte-identical. Only the nine authorized documents changed. No unauthorized additions, modifications or deletions.

### 43. Final external integrity comparison

All 33 scoped external hashes matched. This covers the manifest in §15, excluding runtime logs, database data and uninspected files.

### 44. Persistent PATH comparison

Persistent PATH values were compared by SHA-256 without revealing content. User `E8616CB0C8BDD0B4BFF9729FA617F08DF282EDBACC504C13AEACCA260CF16055` and Machine `6C724BEC6D2B25689DA7DE77EFA205F8E70E13B4AB28A1F04219336B88FA31C2` matched their baselines.

### 45. WEB-T01 through WEB-T60 register

| Test | Objective and expected result | Preconditions | Actual method, result or blocker | Status | Evidence |
|---|---|---|---|---|---|
| WEB-T01 | Applicable governance documents reviewed. | Read-only workspace/host access | Reviewed AGENTS, project and evidence records, roadmap, environment security and test standards. | PASS | §§2–6 |
| WEB-T02 | Explicit owner authorization recorded. | Read-only workspace/host access | Verbatim authorization recorded in §2. | PASS | §§2–6 |
| WEB-T03 | Target project root verified. | Read-only workspace/host access | Get-Location confirmed PSD root. | PASS | §§2–6 |
| WEB-T04 | Target XAMPP2 installation verified. | Read-only workspace/host access | XAMPP2 root and approved Apache binary identified on disk. | PASS | §§2–6 |
| WEB-T05 | Protected XAMPP1 boundary identified. | Read-only workspace/host access | XAMPP1 identified and kept out of execution scope. | PASS | §§2–6 |
| WEB-T06 | Current Apache executable identity verified. | Read-only workspace/host access | Owner TEST A at 2026-12-07T03:46:52.5766351+06:00 confirmed XAMPP2 main/worker executable paths, parent relationship and creation times. | PASS | §§7–9, current owner reconciliation |
| WEB-T07 | Current Apache listener ownership verified. | Read-only workspace/host access | Owner TEST C at 2026-12-07T03:46:52.5766351+06:00 mapped IPv4/IPv6 TCP 80/443 wildcard listeners to main PID 24324. | PASS | §§7–9, current owner reconciliation |
| WEB-T08 | Active configuration context established. | Read-only workspace/host access | Owner TEST B supplied selectors; installed tree parses and predates the process, but exact live loaded bytes and effective context remain unproved. | PARTIAL | §§7–9, current owner reconciliation |
| WEB-T09 | Existing application impact assessed. | Read-only workspace/host access | Assessed shared applications and potential interruption. None incurred. | PASS | §§10–13 |
| WEB-T10 | Existing safe endpoint alternatives assessed. | Read-only workspace/host access | Owner TEST E confirmed 302 loopback root responses; smartphone reached the same-LAN dashboard; TEST J correlated a harmless root GET to access.log line 2231 (302, curl exit 0). Root-request logging only. | PASS | §§10–13, final owner evidence reconciliation |
| WEB-T11 | Project SHA-256 baseline generated. | Read-only workspace/host access | 148 paths, sizes and SHA-256 recorded in §14. | PASS | §§14–17 |
| WEB-T12 | Scoped external SHA-256 baseline generated. | Read-only workspace/host access | 33 scoped external files hashed in §15. | PASS | §§14–17 |
| WEB-T13 | Persistent PATH baseline recorded. | Read-only workspace/host access | User and Machine PATH hashes recorded. | PASS | §§14–17 |
| WEB-T14 | Backup location verified as non-web-accessible. | Read-only workspace/host access | Recovery directory outside document roots and configured alias scopes inspected. | PASS | §§14–17 |
| WEB-T15 | Backup hashes match original files. | Read-only workspace/host access | Nine documentation originals match backup hashes. No configuration mutation to back up. | PASS | §§14–17 |
| WEB-T16 | Rollback procedure prepared. | Read-only workspace/host access | Documentation rollback ready. Exact running-config recovery awaits a selected route and service model. | PARTIAL | §§14–17 |
| WEB-T17 | Manual recovery instructions prepared. | Read-only workspace/host access | Manual file recovery steps documented. Service restoration instructions cannot be finalized before identifying live launch mechanism. | PARTIAL | §§14–17 |
| WEB-T18 | Temporary diagnostic location collision check passed. | Proven live route for runtime testing | Current checks found both reviewed A/B directories and B include absent; checked A-path ancestors had no reparse attributes. Recheck before creation. | PASS | §§18–27, current owner reconciliation |
| WEB-T19 | Relevant IPv4 listener mappings assessed. | Proven live route for runtime testing | Owner TEST C mapped current-at-observation IPv4 wildcard listeners on ports 80/443 to Apache main PID 24324. | PASS | §§18–27, current owner reconciliation |
| WEB-T20 | Relevant IPv6 listener mappings assessed. | Proven live route for runtime testing | Owner TEST C mapped current-at-observation IPv6 wildcard listeners on ports 80/443 to Apache main PID 24324. | PASS | §§18–27, current owner reconciliation |
| WEB-T21 | Virtual-host mappings assessed. | Proven live route for runtime testing | Installed parsed configuration showed main HTTP context and one default SSL vhost using htdocs. | PASS | §§18–27 |
| WEB-T22 | Alias and direct filesystem mappings assessed. | Proven live route for runtime testing | Assessed filesystem roots, PHP CGI and separate local-only phpMyAdmin alias. | PASS | §§18–27 |
| WEB-T23 | Access-control merging assessed. | Proven live route for runtime testing | Installed root deny and htdocs grant identified; active per-route merging needs live attribution. | PASS | §§18–27 |
| WEB-T24 | Rewrite and proxy bypass risks assessed. | Proven live route for runtime testing | Installed tree has ProxyRequests Off and /examples AJP only. TEST H found wildcard AnyDesk PID4804:7070 and WsToastNotification PID14724:8090, plus loopback Code.exe listeners; no named tunnel listener, but VS Code forwarding is UNKNOWN and process roles/path are incomplete. | PASS | §§18–27, final owner evidence reconciliation |
| WEB-T25 | RemoteIP and forwarding-header behavior assessed. | Proven live route for runtime testing | No RemoteIP module seen in the parsed candidate modules. Live peer trust unverified. | PASS | §§18–27 |
| WEB-T26 | Selected access-control mechanism validated. | Proven live route for runtime testing | No selected deployed rule or validated authorization boundary. | BLOCKED | §§18–27 |
| WEB-T27 | Apache syntax validation passed where applicable. | Proven live route for runtime testing | Installed candidate config parsed successfully with native exit 0; no change validated. | PASS | §§18–27 |
| WEB-T28 | Required reload/restart authorization obtained before execution, where applicable. | Proven live route for runtime testing | No service operation undertaken. Separate activation and restoration approval absent if reload becomes necessary. | BLOCKED | §§18–27 |
| WEB-T29 | Harmless marker created without sensitive metadata. | Proven live route for runtime testing | No marker created before Gate A. | BLOCKED | §§21–28 |
| WEB-T30 | Intended IPv4 loopback access verified. | Proven live route for runtime testing | Owner TEST E reached existing root over IPv4 (HTTP 302, curl exit 0); candidate marker authorization was not tested. | BLOCKED | §§21–28, current owner reconciliation |
| WEB-T31 | Intended IPv6 loopback access verified or conclusively addressed. | Proven live route for runtime testing | Owner TEST E reached existing root over IPv6 (HTTP 302, curl exit 0); candidate marker authorization was not tested. | BLOCKED | §§21–28, current owner reconciliation |
| WEB-T32 | Approved hostname mapping verified. | Proven live route for runtime testing | No approved marker/diagnostic hostname mapping deployed. | BLOCKED | §§21–28 |
| WEB-T33 | Non-loopback IPv4 access denied or conclusively excluded. | Proven live route for runtime testing | Smartphone reached ordinary dashboard at 192.168.0.134 on same Wi-Fi; this establishes client readiness only, not marker denial. | BLOCKED | §§21–28, current owner reconciliation |
| WEB-T34 | Non-loopback IPv6 access denied or conclusively excluded. | Proven live route for runtime testing | TEST I found only Ethernet link-local fe80::c28d:7f1:704d:f26e%12; smartphone IPv6 capability and non-loopback path remain UNKNOWN. | BLOCKED | §§21–28, final owner evidence reconciliation |
| WEB-T35 | Alternate Host and virtual-host bypass tests passed. | Proven live route for runtime testing | Alternate host tests not run before a safe route exists. | BLOCKED | §§21–28 |
| WEB-T36 | Alias and direct-path bypass tests passed. | Proven live route for runtime testing | Alias and direct path tests not run before a safe route exists. | BLOCKED | §§21–28 |
| WEB-T37 | Relevant HTTP/HTTPS alternate mappings assessed and tested. | Proven live route for runtime testing | Installed HTTP/HTTPS root mappings assessed. No runtime bypass or marker test executed. | BLOCKED | §§21–28 |
| WEB-T38 | Relevant URL normalization and encoding bypass tests passed. | Proven live route for runtime testing | No normalization probe before preflight approval. | BLOCKED | §§21–28 |
| WEB-T39 | Spoofed forwarding-header bypass tests passed where applicable. | Proven live route for runtime testing | No forwarded-header probe before preflight approval. | BLOCKED | §§21–28 |
| WEB-T40 | Gate B passed before diagnostic creation. | Proven live route for runtime testing | Gate B not entered. | BLOCKED | §§21–28 |
| WEB-T41 | Diagnostic contains only approved metadata operations. | Gate B for any new runtime output | No diagnostic created. Planned schema is listed in §29. | BLOCKED | §§29–37 |
| WEB-T42 | Diagnostic executes through the intended live Apache instance. | Gate B for any new runtime output | No diagnostic request executed. | BLOCKED | §§29–37 |
| WEB-T43 | Response schema and field types validated. | Gate B for any new runtime output | No diagnostic response to validate. | BLOCKED | §§29–37 |
| WEB-T44 | PHP version verified. | Gate B for any new runtime output | Prior owner authenticated phpMyAdmin confirms Apache-served PHP 8.4.27. | PASS | §§29–37 |
| WEB-T45 | PHP SAPI verified. | Gate B for any new runtime output | Actual web SAPI unavailable. | BLOCKED | §§29–37 |
| WEB-T46 | Loaded configuration file verified. | Gate B for any new runtime output | Loaded web INI unavailable. | BLOCKED | §§29–37 |
| WEB-T47 | Extension directory verified. | Gate B for any new runtime output | Effective web extension directory unavailable. | BLOCKED | §§29–37 |
| WEB-T48 | Configuration search path and additional INI metadata recorded. | Gate B for any new runtime output | Web configuration search path and parsed INIs unavailable. | BLOCKED | §§29–37 |
| WEB-T49 | All 13 required extension checks executed. | Gate B for any new runtime output | Two required web modules established historically; remaining 11 unavailable. | BLOCKED | §§29–37 |
| WEB-T50 | All nine feature extension checks executed. | Gate B for any new runtime output | Two feature web modules established historically; remaining seven unavailable. | BLOCKED | §§29–37 |
| WEB-T51 | OPcache availability and enablement recorded. | Gate B for any new runtime output | Web OPcache unverified. | BLOCKED | §§29–37 |
| WEB-T52 | No unauthorized metadata returned. | Gate B for any new runtime output | No endpoint or metadata response existed in this operation. | NOT APPLICABLE | §§29–37 |
| WEB-T53 | Diagnostic and harmless marker removed. | Applicable artifact or final inventory | No marker or endpoint created, so removal did not apply. | NOT APPLICABLE | §§38–41 |
| WEB-T54 | Temporary configuration restored. | Applicable artifact or final inventory | No Apache configuration modified, so restoration did not apply. | NOT APPLICABLE | §§38–41 |
| WEB-T55 | Restored Apache configuration syntax validated. | Applicable artifact or final inventory | No restored config to reparse. Original baseline config already parsed successfully. | NOT APPLICABLE | §§38–41 |
| WEB-T56 | Applicable running Apache configuration restored. | Applicable artifact or final inventory | Running Apache configuration was not activated or changed by this operation. | NOT APPLICABLE | §§38–41 |
| WEB-T57 | Diagnostic URL and alternate mappings no longer return metadata. | Applicable artifact or final inventory | No temporary diagnostic URL existed to retest. | NOT APPLICABLE | §§38–41 |
| WEB-T58 | Project integrity comparison passed. | Applicable artifact or final inventory | Final 139 protected project files matched their hashes. | PASS | §§42–54 |
| WEB-T59 | Scoped external integrity and persistent PATH comparison passed. | Applicable artifact or final inventory | 33 scoped external file hashes and two persistent PATH hashes matched. | PASS | §§42–54 |
| WEB-T60 | Final evidence, register reconciliation and restoration report completed. | Applicable artifact or final inventory | Operation registers, integrity results and no-mutation outcome recorded. | PASS | §§42–54 |

### 46. WEB-AC001 through WEB-AC080 register

| Criterion | Requirement | Related tests | Status | Evidence and justification |
|---|---|---|---|---|
| WEB-AC001 | Owner authorization is preserved verbatim. | WEB-T01–WEB-T09 | PASS | Verbatim owner authorization quoted in §2. |
| WEB-AC002 | Operation remains within PRE-01 scope. | WEB-T01–WEB-T09 | PASS | Continuation of PRE-01 only. |
| WEB-AC003 | Applicable governance documents are reviewed. | WEB-T01–WEB-T09 | PASS | Project/governance and verification standards reviewed. |
| WEB-AC004 | No unrelated implementation is started. | WEB-T01–WEB-T09 | PASS | No further implementation task initiated. |
| WEB-AC005 | No unauthorized permanent technical change occurs. | WEB-T01–WEB-T09 | PASS | Only authorized documentation changed; archive is external. |
| WEB-AC006 | Reload/restart authorization is treated separately. | WEB-T01–WEB-T09 | PASS | Activation and restoration service control distinguished. |
| WEB-AC007 | Service-control approval covers restoration where required. | WEB-T01–WEB-T09 | BLOCKED | No approved service sequence exists; whether one is required awaits live attribution. |
| WEB-AC008 | Existing application impact is documented. | WEB-T01–WEB-T09 | PASS | Potential shared Apache impact documented; no actual service interruption. |
| WEB-AC009 | Target project root is verified. | WEB-T03–WEB-T08 | PASS | Confirmed PSD root. |
| WEB-AC010 | Target XAMPP2 identity is verified. | WEB-T03–WEB-T08 | PASS | Verified target XAMPP2 path and parsed approved binary. |
| WEB-AC011 | Protected XAMPP1 boundary is maintained. | WEB-T03–WEB-T08 | PASS | Protected XAMPP1 untouched. |
| WEB-AC012 | Current Apache executable identity is established. | WEB-T03–WEB-T08 | PASS | Owner TEST A established XAMPP2 main/worker executable and parent identities at the recorded timestamp. |
| WEB-AC013 | Current listener ownership is established. | WEB-T03–WEB-T08 | PASS | Owner TEST C mapped all four IPv4/IPv6 HTTP/HTTPS wildcard sockets to main PID 24324 at the recorded timestamp. |
| WEB-AC014 | Actual configuration context is established. | WEB-T03–WEB-T08 | PARTIAL | Process/controller/default context and file times support attribution, but exact live config bytes and effective rules are not proven. |
| WEB-AC015 | Historical observations are distinguished from current evidence. | WEB-T03–WEB-T08 | PASS | Historical and current evidence distinguished. |
| WEB-AC016 | No alternate Apache or PHP server substitutes for the target instance. | WEB-T03–WEB-T08 | PASS | No replacement Apache or PHP server used. |
| WEB-AC017 | Project baseline manifest is complete within the defined scope. | WEB-T11–WEB-T18 | PASS | Full 148-entry size/hash manifest in §14. |
| WEB-AC018 | Scoped external baseline is documented. | WEB-T11–WEB-T18 | PASS | 33-file external manifest in §15. |
| WEB-AC019 | SHA-256 is used consistently. | WEB-T11–WEB-T18 | PASS | SHA-256 computed for files and PATH values. |
| WEB-AC020 | Backup location is non-web-accessible. | WEB-T11–WEB-T18 | PASS | Documentation backup outside known web roots and alias scope. |
| WEB-AC021 | Backup files match original hashes. | WEB-T11–WEB-T18 | PASS | Nine copied originals match baseline hashes. |
| WEB-AC022 | Original encoding and line endings are preserved. | WEB-T11–WEB-T18 | PASS | Byte copies retain exact encoding and line endings. |
| WEB-AC023 | Rollback plan exists before mutation. | WEB-T11–WEB-T18 | PARTIAL | Documentation rollback ready. Apache restoration plan conditional on runtime attribution and selected mechanism. |
| WEB-AC024 | Manual recovery procedure exists before mutation. | WEB-T11–WEB-T18 | PARTIAL | Manual file recovery recorded. Cannot finalize live restoration commands. |
| WEB-AC025 | Persistent PATH baseline is preserved. | WEB-T11–WEB-T18 | PASS | User and Machine persistent PATH baseline captured and unchanged. |
| WEB-AC026 | Temporary resource locations are collision-free. | WEB-T11–WEB-T18 | PASS | Rechecked exact reviewed candidate paths absent; checked A-path ancestors are ordinary directories without reparse attributes. Recheck before creation. |
| WEB-AC027 | Diagnostic isolation design is documented. | WEB-T19–WEB-T28 | PASS | Proposed layered serving-boundary design documented without deployment. |
| WEB-AC028 | Access control is deny-by-default. | WEB-T19–WEB-T28 | BLOCKED | No effective diagnostic rule validated. Creation denied by preflight. |
| WEB-AC029 | IPv4 loopback behavior is addressed. | WEB-T19–WEB-T28 | PARTIAL | Owner root request returned 302 over IPv4; candidate-marker authorization behavior remains untested. |
| WEB-AC030 | IPv6 loopback behavior is addressed. | WEB-T19–WEB-T28 | PARTIAL | Owner root request returned 302 over IPv6; candidate-marker and mapped-address behavior remain untested. |
| WEB-AC031 | Non-loopback IPv4 exposure is excluded. | WEB-T19–WEB-T28 | BLOCKED | The dashboard is reachable from the same-LAN smartphone; isolation of the not-yet-created marker route is untested. |
| WEB-AC032 | Non-loopback IPv6 exposure is excluded. | WEB-T19–WEB-T28 | BLOCKED | TEST I establishes only host Ethernet link-local IPv6; smartphone IPv6 capability and a tested/excluded non-loopback route remain UNKNOWN. |
| WEB-AC033 | Alternate virtual-host bypasses are excluded. | WEB-T19–WEB-T28 | BLOCKED | Installed vhost mappings assessed; live bypass exclusions unavailable. |
| WEB-AC034 | Alternate alias bypasses are excluded. | WEB-T19–WEB-T28 | BLOCKED | Installed aliases assessed; marker/bypass tests unavailable. |
| WEB-AC035 | Direct filesystem URL bypasses are excluded. | WEB-T19–WEB-T28 | BLOCKED | Document-root and dedicated-location implications assessed only statically. |
| WEB-AC036 | Relevant rewrite bypasses are excluded. | WEB-T19–WEB-T28 | BLOCKED | No live rewrite proof or equivalent marker. |
| WEB-AC037 | Relevant proxy bypasses are excluded. | WEB-T19–WEB-T28 | BLOCKED | TEST H adds AnyDesk/WsToast wildcard and loopback Code.exe listeners; AnyDesk is owner-declared desktop-only, but forwarding is not disproved; VS Code tunnel is UNKNOWN and WsToast identity incomplete. No direct Apache relay was demonstrated. |
| WEB-AC038 | Forwarding-header trust risks are addressed. | WEB-T19–WEB-T28 | PARTIAL | Direct-peer versus supplied-header handling addressed in design; actual live trust remains unverified. |
| WEB-AC039 | Access-control merging is evaluated. | WEB-T19–WEB-T28 | PARTIAL | Static root deny, htdocs grant/AllowOverride All and relevant FilesMatch rules assessed; live merging and request-time behavior remain unproven. |
| WEB-AC040 | Applicable Apache configuration syntax validation passes. | WEB-T19–WEB-T28 | PASS | Approved binary parsed installed candidate successfully, exit 0. |
| WEB-AC041 | Harmless marker contains no sensitive metadata. | WEB-T26–WEB-T40 | BLOCKED | No harmless marker created. |
| WEB-AC042 | Harmless marker authorization is equivalent to the intended diagnostic authorization. | WEB-T26–WEB-T40 | BLOCKED | No marker or rule to compare against intended diagnostic authorization. |
| WEB-AC043 | Positive loopback access is verified. | WEB-T26–WEB-T40 | BLOCKED | Direct IPv4 socket access denied; no positive probe. |
| WEB-AC044 | Relevant negative access tests are completed or conclusively addressed. | WEB-T26–WEB-T40 | BLOCKED | No required negative probes executed. |
| WEB-AC045 | No localhost-only assumption substitutes for isolation evidence. | WEB-T26–WEB-T40 | PASS | No inference of safety from localhost alone. |
| WEB-AC046 | No random-filename assumption substitutes for authorization. | WEB-T26–WEB-T40 | PASS | No filename-based assumption of isolation. |
| WEB-AC047 | No application-level IP check substitutes for Apache authorization. | WEB-T26–WEB-T40 | PASS | No PHP-level check substituted for Apache authorization. |
| WEB-AC048 | Diagnostic is created only after Gate B passes. | WEB-T26–WEB-T40 | PASS | Gate B did not pass; diagnostic was not created. |
| WEB-AC049 | Diagnostic contains no phpinfo call. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic source exists to validate. |
| WEB-AC050 | Diagnostic uses an allowlisted metadata schema. | WEB-T40–WEB-T43 | BLOCKED | Allowlisted schema planned; no implemented payload. |
| WEB-AC051 | Diagnostic accepts no arbitrary executable input. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic deployed or assessed for input behavior. |
| WEB-AC052 | Diagnostic performs no database access. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic or database operation performed; diagnostic behavior not implemented. |
| WEB-AC053 | Diagnostic performs no arbitrary file reads. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic created; no arbitrary file-read test. |
| WEB-AC054 | Diagnostic exposes no credentials or environment dumps. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic response or sensitive output. |
| WEB-AC055 | Diagnostic response is non-cacheable. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic response or header test. |
| WEB-AC056 | Diagnostic execution uses the intended live Apache/PHP instance. | WEB-T40–WEB-T43 | BLOCKED | Intended live runtime diagnostic could not execute. |
| WEB-AC057 | Diagnostic lifetime is minimized. | WEB-T40–WEB-T43 | BLOCKED | No diagnostic lifetime because no artifact created. |
| WEB-AC058 | Unexpected exposure triggers immediate cleanup. | WEB-T40–WEB-T43 | NOT APPLICABLE | No diagnostic created; exposure-triggered remediation not exercised. |
| WEB-AC059 | Actual web PHP version is recorded. | WEB-T44–WEB-T52 | PASS | Historical owner authenticated Home confirms Apache-served PHP 8.4.27. |
| WEB-AC060 | Actual web PHP SAPI is recorded. | WEB-T44–WEB-T52 | BLOCKED | Web SAPI unavailable. |
| WEB-AC061 | Actual loaded web php.ini is recorded. | WEB-T44–WEB-T52 | BLOCKED | Loaded web INI unavailable. |
| WEB-AC062 | Actual web extension directory is recorded. | WEB-T44–WEB-T52 | BLOCKED | Web extension directory unavailable. |
| WEB-AC063 | Configuration search path and additional INI observations are recorded or explicitly qualified. | WEB-T44–WEB-T52 | PASS | Both INI search and additional parsed files explicitly qualified as unavailable. |
| WEB-AC064 | All 13 required extension observations are recorded. | WEB-T44–WEB-T52 | PARTIAL | curl and mbstring confirmed; 11 required modules not established. |
| WEB-AC065 | All nine feature extension observations are recorded. | WEB-T44–WEB-T52 | PARTIAL | mysqli and sodium confirmed; seven feature modules not established. |
| WEB-AC066 | OPcache availability and enablement are recorded. | WEB-T44–WEB-T52 | BLOCKED | Web OPcache availability and enablement not measured. |
| WEB-AC067 | CLI/web comparison distinguishes expected differences from mismatches. | WEB-T44–WEB-T52 | PARTIAL | Historical CLI and web versions match. Full comparison awaits remaining runtime values. |
| WEB-AC068 | Runtime mismatches are reported without unauthorized correction. | WEB-T44–WEB-T52 | PASS | No new runtime mismatch established and no unauthorized correction performed. |
| WEB-AC069 | Diagnostic file is removed. | WEB-T53–WEB-T57 | NOT APPLICABLE | No diagnostic existed to remove. |
| WEB-AC070 | Harmless marker and temporary artifacts are removed. | WEB-T53–WEB-T57 | NOT APPLICABLE | No temporary marker existed to remove. |
| WEB-AC071 | Original configuration is restored byte-for-byte. | WEB-T53–WEB-T57 | NOT APPLICABLE | No Apache installation configuration changes to restore. |
| WEB-AC072 | Restored configuration syntax is valid. | WEB-T53–WEB-T57 | NOT APPLICABLE | No restoration performed; baseline syntax check passed. |
| WEB-AC073 | Applicable running Apache configuration is restored. | WEB-T53–WEB-T57 | NOT APPLICABLE | No running configuration change to restore. |
| WEB-AC074 | Diagnostic metadata is no longer retrievable. | WEB-T53–WEB-T57 | NOT APPLICABLE | No diagnostic URL ever existed in this operation. |
| WEB-AC075 | Protected project files remain byte-identical. | WEB-T58–WEB-T60 | PASS | 139 other project files byte-identical. |
| WEB-AC076 | Scoped protected external files remain byte-identical. | WEB-T58–WEB-T60 | PASS | 33 selected external files byte-identical. |
| WEB-AC077 | Persistent PATH remains unchanged. | WEB-T58–WEB-T60 | PASS | User and Machine PATH hashes unchanged. |
| WEB-AC078 | Existing validation registers are reconciled by individual identifier. | WEB-T58–WEB-T60 | PASS | Original and supplemental statuses reconciled by ID, no new transitions without evidence. |
| WEB-AC079 | Historical evidence, limitations and unresolved findings are preserved. | WEB-T58–WEB-T60 | PASS | Historical owner and Codex evidence retained verbatim in original prefix. |
| WEB-AC080 | PRE-01-WEB-01 ends without unauthorized formal acceptance or downstream task initiation. | WEB-T58–WEB-T60 | PASS | Stopped at Gate A without service-control, formal acceptance or later task. |

### 47. Original PRE-01 register reconciliation

Individual unresolved items retain prior status: PRE01-T38 UNVERIFIED for effective live config; T41, T42 and T44–48 BLOCKED for isolation/remaining runtime; T49, T50 and T119 NOT APPLICABLE since no diagnostic existed. T43 remains PASS on historical owner PHP version. PRE01-AC-068, AC-081 and AC-083 remain PARTIAL. AC-072, AC-074, AC-078–080 and AC-082 remain BLOCKED. AC-075, AC-084, AC-085 and AC-173 remain NOT APPLICABLE. AC-070 and AC-077 remain PASS on prior owner evidence. No original ID transitioned.

### 48. Existing supplemental register reconciliation

PRE01-W05, W09–W12 and PRE01-FC-070–071 remain BLOCKED. PRE01-FC-072 remains PARTIAL. PRE01-W08 and FC-069 retain the prior PASS for PHP version. No corrective supplemental ID transitioned.

### 49. Findings and unresolved limitations

No newly verified web-runtime fields in this operation. PRE01-F01 source review pending and F02–06 open downstream. Current Apache attribution and effective isolation remain prerequisites. The current limitations are execution-context restrictions and do not establish that Apache is stopped.

### 50. Authorized documentation modifications

Updated changelog, setup, status, decision register, known issues, roadmap index, task register, review findings plan and this authoritative PRE-01 report. Prior report remains the exact byte prefix.

### 51. Backup retention status

Documentation backups retained at `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-WEB-01-i7mjccarjxi/documentation-backup`. No external configuration backup was needed or created, and no sensitive backup is included in the workspace export.

### 52. Remaining owner actions

From the owner’s existing ordinary PowerShell session, collect this narrow read-only output. If a command is denied, return only the error. Do not change execution policy, elevate, or interrupt the service.

~~~powershell
$apache = Get-CimInstance Win32_Process -Filter "Name='httpd.exe'" |
    Where-Object { $_.ExecutablePath -ieq 'C:\newserver\xampp2\apache\bin\httpd.exe' }
$apache | Select-Object ProcessId, ParentProcessId, ExecutablePath
if ($apache) {
    Get-NetTCPConnection -State Listen |
        Where-Object { $_.OwningProcess -in $apache.ProcessId } |
        Select-Object LocalAddress, LocalPort, OwningProcess
    Get-CimInstance Win32_Service |
        Where-Object { $_.ProcessId -in $apache.ProcessId } |
        Select-Object Name, State, ProcessId
}
~~~

Also confirm whether XAMPP Control Panel or a Windows service starts that instance, and provide only the Apache config selectors (`-d`, `-f`, `-n`, and any relevant `-D`) if present. Omit the rest of any command line. Use only the known harmless localhost Home page to establish ordinary reachability if useful. Do not open a PHP information page or create any file. If this establishes a current runtime and a safe design requires service-control operations, request separate authorization for the precise activation **and** restoration sequence before touching Apache configuration.

### 53. Final PRE-01-WEB-01 status

**PRE-01-WEB-01 — PREFLIGHT BLOCKED.** None of the reload/restart approval conditions was deemed satisfied or bypassed. A trigger for separate service-control approval has not yet been established. Do not attempt to deploy the diagnostic on the available evidence.

### 54. Final PRE-01 readiness recommendation

**PRE-01 remains PARTIAL · SAFE WEB RUNTIME VERIFICATION BLOCKED.** Existing owner evidence is preserved. Formal acceptance remains reserved for owner review. PRE-02, PRE-03 and PSD-010 remain unstarted. DEC-014 is mandatory and pending. DB-A01–03 remain proposed.

| Validation layer | Total | PASS | FAIL | BLOCKED | PARTIAL | UNVERIFIED | NOT APPLICABLE | Pass % of complete total |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Original tests | 125 | 114 | 0 | 7 | 0 | 1 | 3 | 91.20% |
| Original acceptance | 206 | 193 | 0 | 6 | 3 | 0 | 4 | 93.69% |
| Corrective supplemental tests | 64 | 57 | 0 | 5 | 0 | 0 | 2 | 89.06% |
| Corrective supplemental acceptance | 100 | 93 | 0 | 2 | 1 | 0 | 4 | 93.00% |
| WEB-01 tests | 60 | 22 | 0 | 27 | 5 | 0 | 6 | 36.67% |
| WEB-01 acceptance | 80 | 34 | 0 | 29 | 10 | 0 | 7 | 42.50% |

Export path: `C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE-01-WEB-01-i7mjccarjxi/PSD-PRE-01-FINAL-FULL-WORKSPACE.zip`. The external export is created after documentation synchronization. The archive hash and entry verification are recorded externally and in the execution handoff so the archived workspace does not need to contain its own archive hash.


## WEB-01 owner evidence and isolation design

**PRE-01-WEB-01 remains PREFLIGHT BLOCKED at the effective-config and route-isolation gate.** The owner evidence resolves current process and listener ownership at its recorded timestamp. This continuation was limited to documentation synchronization, read-only inspection and proposed design. No endpoint, marker, .htaccess, include, or technical change was created. No service control occurred.

### Owner-assisted live Apache evidence

Source: Project Owner's Windows PowerShell session, 2026-12-07T03:27:26.2695227+06:00. These values are time-bound. They do not alter the historical Codex CIM denial or loopback socket failure.

| Role | PID | Parent PID | Executable | Observed config selectors |
|---|---:|---:|---|---|
| Main | 24324 | 23508 | c:\newserver\xampp2\apache\bin\httpd.exe | None detected by the supplied selector query |
| Worker | 23308 | 24324 | C:\newserver\xampp2\apache\bin\httpd.exe | -d C:/newserver/xampp2/apache |

Parent executable identity 23508 was not queried. Every observed listener (0.0.0.0:80, 0.0.0.0:443, [::]:80, [::]:443) belonged to PID 24324. No service row matched the queried process IDs. The owner reports starting this instance with the XAMPP Control Panel Start button, consistent with that result. This does not establish whether other unrelated services exist. The worker selector identifies its ServerRoot. It does not prove the running main config filename, exact loaded includes or effective route-level merge. Wildcard listening does not establish either loopback isolation or external reachability. PRE01-F04 stays open.

### Independent archive and Composer review

The architect reviewed PSD-PRE-01-FINAL-FULL-WORKSPACE.zip and verified SHA-256 007c562275b266e953ec365d90f94701e8ce873adc37bcc3eaf3a4545d381b8e. Codex also rechecked that file's digest. It is the historical reviewed export, not a new export of this addendum. The architect reported 148 files in the reviewed workspace versus 147 in the accepted ENV-01-R1 snapshot, 138 historical byte-identical files across those two snapshots, zero deletions, and scripts/verify-environment.ps1 as the sole changed technical file in PRE-01. The wrappers and VS Code settings were unchanged. Archive integrity, protected manifest entries and register arithmetic were independently reviewed.

**PRE01-F01 — CORRECTED — SOURCE REVIEWED — RUNTIME VERIFIED.** Formal owner acceptance remains pending.

| Observation | Disposition |
|---|---|
| PRE01-IR-F01 · Composer legitimate output-format changes may require updating the parser. | Non-blocking maintenance observation pending owner disposition. No demonstrated current runtime failure. |
| PRE01-IR-F02 · Timeout cleanup exception handling could defensively guard process-state property access. | Non-blocking maintenance observation pending owner disposition. No demonstrated current runtime failure. |

OPcache extension availability and effective enablement remain separate checks. No verifier change or new correction was authorized or performed.

### Isolation alternatives and review decision

**A · Prefer a no-reload candidate if its effective context can be proved.** In the installed on-disk parse, the main htdocs rule uses AllowOverride All and Require all granted; the HTTPS default vhost uses the same htdocs. mod_authz_core and mod_authz_host are present in that parse. The main file has rewrite/proxy modules configured, RemoteIP commented out, and the AJP include maps /examples. The XAMPP CGI and phpMyAdmin aliases are separate. Previous inspection found no htdocs/PSD/dashboard .htaccess or link at the checked paths. Apache authorization can be overridden at later merge stages and shared files can have alternate routes, so these disk facts are insufficient to approve A.

Proposed dedicated location for A is C:\newserver\xampp2\htdocs\__psd_web01_20261207_032726 and mapping is /__psd_web01_20261207_032726/marker.txt and /__psd_web01_20261207_032726/runtime.php. The directory was absent at assessment time; check again and resolve every ancestor for reparse points before any approved creation. The proposed .htaccess consists exactly of the authorization block below, installed before any marker. No existing file, unrelated application or global directive would change and no reload is needed if the actual loaded override/merge context supports this design. Require owner confirmation of the effective site mappings, absence of any local HTTP relay into the route and support for the authorization block before a marker is eligible. Any alternative rule that overrides these restrictions, including Location, rewrite, proxy or conditional sections, disqualifies A until resolved. Do not proceed from the observed AllowOverride alone.

~~~apache
AuthMerging Off
Require all denied
<FilesMatch "^(marker[.]txt|runtime[.]php)$">
    AuthMerging Off
    <RequireAll>
        Require ip 127.0.0.1 ::1
        Require expr "%{CONN_REMOTE_ADDR} == '127.0.0.1' || %{CONN_REMOTE_ADDR} == '::1'"
        Require expr "%{HTTPS} == 'off' && %{SERVER_PORT} == '80'"
        Require expr "%{HTTP_HOST} in { '127.0.0.1', '127.0.0.1:80', '[::1]', '[::1]:80' }"
        Require expr "%{THE_REQUEST} =~ m#^GET /__psd_web01_20261207_032726/(marker[.]txt|runtime[.]php) HTTP/1[.]1$#"
        Require expr "-z req('Forwarded') && -z req('X-Forwarded-For') && -z req('X-Real-IP')"
    </RequireAll>
</FilesMatch>
~~~

The paired Require rules check Apache's effective address and the underlying connection peer. The raw request and authority constraints reject alternate forms, HTTPS and non-literal hosts for the selected HTTP-only URL. Noncanonical or IPv4-mapped peers fail closed if Apache does not present them as one of the exact approved addresses. A failed local IPv6 test remains a blocker unless the approved design can conclusively exclude IPv6 access. Forwarding headers are rejected, but that cannot prove absence of a local relay that strips headers. These are untested candidate directives. [Apache expression variables](https://httpd.apache.org/docs/2.4/expr.html) · [Authorization merging](https://httpd.apache.org/docs/2.4/mod/mod_authz_core.html) · [Configuration section order](https://httpd.apache.org/docs/2.4/sections.html)

**B · Exact dedicated mapping fallback, for review only.** If A cannot be established, use the dedicated directory C:\newserver\xampp2\psd-web01-20261207-032726 outside htdocs and existing application roots. The candidate directory and include file were absent when checked. Only the following external files would be affected: one append to the **confirmed** active main conf (candidate C:\newserver\xampp2\apache\conf\httpd.conf), new C:\newserver\xampp2\apache\conf\extra\psd-web01-20261207-032726.conf, and the operation-owned marker and PHP file under the new directory. The same URL and authority are retained. No unrelated listener, vhost, PHP handler or default authorization changes. Proposed diff against the installed main config, subject to live attribution:

~~~diff
+Include "conf/extra/psd-web01-20261207-032726.conf"
~~~

Full proposed contents of the new include:

~~~apache
AliasMatch "^/__psd_web01_20261207_032726/(marker[.]txt|runtime[.]php)$" "C:/newserver/xampp2/psd-web01-20261207-032726/$1"

<Directory "C:/newserver/xampp2/psd-web01-20261207-032726">
    AllowOverride None
    Options None
    AcceptPathInfo Off
    AuthMerging Off
    Require all denied
    <FilesMatch "^(marker[.]txt|runtime[.]php)$">
        AuthMerging Off
        <RequireAll>
            Require ip 127.0.0.1 ::1
            Require expr "%{CONN_REMOTE_ADDR} == '127.0.0.1' || %{CONN_REMOTE_ADDR} == '::1'"
            Require expr "%{HTTPS} == 'off' && %{SERVER_PORT} == '80'"
            Require expr "%{HTTP_HOST} in { '127.0.0.1', '127.0.0.1:80', '[::1]', '[::1]:80' }"
            Require expr "%{THE_REQUEST} =~ m#^GET /__psd_web01_20261207_032726/(marker[.]txt|runtime[.]php) HTTP/1[.]1$#"
            Require expr "-z req('Forwarded') && -z req('X-Forwarded-For') && -z req('X-Real-IP')"
        </RequireAll>
    </FilesMatch>
</Directory>
~~~

The filesystem rule is necessary even if the URL is unique. Neither an alias nor a literal localhost authority is a complete access boundary. Confirm the same inherited PHP handler for the intended file, no junctions/alternate physical paths, no broader or later allow rule and no local reverse-proxy relay. No selection or deployment until those controls are independently reviewed. [Apache AliasMatch](https://httpd.apache.org/docs/2.4/mod/mod_alias.html) · [Apache configuration sections](https://httpd.apache.org/docs/2.4/sections.html)

B requires the live process to reread configuration twice. The proposed service-control sequence, **only after separate explicit approval for activation and restoration**, is: verify target via owner process/listener evidence; schedule a shared-service maintenance window; make byte-verified backups outside served roots; apply only the reviewed include diff; syntax-check using the approved binary and exact confirmed main config; in the same XAMPP Control Panel use Apache Stop then Start and verify new process/listener ownership and normal unrelated site reachability. Before restoration, delete diagnostic first and then the marker; restore exact main config bytes and remove the operation include; syntax-check the restored config; use the same panel Stop then Start again; confirm recovered process/listeners, normal known harmless HTTP/HTTPS pages and no diagnostic route. Both stop/start pairs can interrupt in-flight requests across all shared applications; duration is unresolved until an owner window and operator readiness are confirmed. On failure, stop testing, remove any diagnostic immediately, restore verified original bytes, record failure and use only the approved recovery service sequence. Leave the service-control mechanism to the owner. No service command was run. [Apache on Windows](https://httpd.apache.org/docs/2.4/platform/windows.html)

### Owner-assisted execution gates for a later approved run

1. Confirm at review whether to pursue A. Supply a current, scoped inspection of effective candidate-path overrides/merge, vhosts, aliases and local proxy topology, plus availability of a genuinely non-loopback test client. Refresh known live identity only if stale. No need to repeat Composer or database verification. If A cannot meet these conditions, review B and grant or deny the two exact stop/start operations together. Neither route should be created during this reconciliation.
2. Only after design approval and preflight: validate configuration context, collision absence and paths/ACLs. Create only the restrictive authorization and a fixed text marker (e.g. WEB01-MARKER) in the reserved directory. PHP must remain absent. For B, use only the approved activation sequence. For A, re-read the on-disk temporary files and confirm the active authorization context without service control.
3. Positive marker tests from owner host (later approved run only). Both must return exactly the marker with HTTP 200, no redirect. The same command options apply to a subsequent approved metadata request. Do not use the dashboard PHP info page.

~~~powershell
curl.exe --noproxy "*" --http1.1 --connect-timeout 3 --max-time 5 -sS -w ' status=%{http_code}\n' 'http://127.0.0.1/__psd_web01_20261207_032726/marker.txt'
curl.exe --noproxy "*" --http1.1 --connect-timeout 3 --max-time 5 -sS -w ' status=%{http_code}\n' 'http://[::1]/__psd_web01_20261207_032726/marker.txt'
~~~

4. Negative marker tests: in the approved Windows test context use the same curl options from a controlled truly non-loopback client against the owner-confirmed Apache IPv4 and IPv6 addresses; a same-machine LAN-IP request is supplemental. Test ordinary authorized alternate Host, HTTPS, direct or alternate alias routes, encoded/normalized spellings and supplied forwarding headers with the harmless marker only. Expect no marker, redirects to the marker or diagnostic metadata. Corroborate denial at the intended server and record approved route and matched process, so a client network error or generic 404 does not prove the access boundary. If a relevant path or address family cannot be tested or conclusively excluded, stop before creating PHP.
5. After all mandatory isolation checks pass, create only runtime.php under the validated identical rule. Use metadata-only, non-cacheable JSON: PHP version and SAPI, loaded INI, safe configuration search/parsed INI fields, extension directory, booleans for the 13 required and nine feature extensions, OPcache extension availability and separately effective enablement, and minimal server software identity. No input execution, arbitrary reads, phpinfo, environment dump, credentials, headers, or database operations. The PHP payload must independently verify loopback peer and send no metadata on failure. Compare actual web values against verified CLI values and report differences without modifying settings.
6. Always remove runtime.php first, then marker and .htaccess or the operation include as applicable. Remove only empty verified operation directories. Do not remove any pre-existing file. Restore original config bytes and execute restoration service control only under its explicit authorization if B was used. Recheck document absence and that prior URLs/alternate mappings return no operation content. Compare the protected project/external file hashes, original config SHA-256 and persistent PATH digests, plus current live process/listener/known harmless route status if a restart occurred.

### Register reconciliation

| ID | Prior | Current | Basis |
|---|---|---|---|
| WEB-T06 | BLOCKED | PASS | Owner matched current main and worker executable paths to XAMPP2. |
| WEB-T07 | BLOCKED | PASS | Owner mapped all four HTTP/HTTPS sockets to main PID 24324. |
| WEB-T08 | PARTIAL | PARTIAL | Worker ServerRoot and launch method now observed. Complete active configuration remains unproved. |
| WEB-T18 | BLOCKED | PASS | Both exact proposed locations and B include were absent at assessment time. Recheck before any creation. |
| WEB-T19 | PARTIAL | PASS | Owner IPv4 HTTP and HTTPS wildcard listeners mapped to observed main. This is mapping evidence only. |
| WEB-T20 | PARTIAL | PASS | Owner IPv6 HTTP and HTTPS wildcard listeners mapped to observed main. This is mapping evidence only. |
| WEB-AC012 | BLOCKED | PASS | Owner main and worker execute the approved binary. |
| WEB-AC013 | BLOCKED | PASS | Owner current-at-observation listener ownership established. |
| WEB-AC014 | PARTIAL | PARTIAL | No proof of the complete effective running configuration. |
| WEB-AC026 | BLOCKED | PASS | Operation-specific paths checked collision-free at assessment time. |
| WEB-AC027 | PASS | PASS | Exact candidate protective directives and gates now documented. |
| WEB-AC029 | PARTIAL | PARTIAL | IPv4 design defined; no live localhost or denial evidence. |
| WEB-AC030 | PARTIAL | PARTIAL | IPv6 design defined; no live localhost or denial evidence. |

No effective isolation, unexecuted diagnostic or cleanup requirement moved to PASS. No original or corrective supplemental status changed. All findings PRE01-F02–06 remain open downstream.

| Register | Total | Pass | Blocked | Partial | Unverified | N/A |
|---|---:|---:|---:|---:|---:|---:|
| Original tests | 125 | 114 | 7 | 0 | 1 | 3 |
| Original acceptance | 206 | 193 | 6 | 3 | 0 | 4 |
| Corrective tests | 64 | 57 | 5 | 0 | 0 | 2 |
| Corrective acceptance | 100 | 93 | 2 | 1 | 0 | 4 |
| WEB-01 tests | 60 | 27 | 24 | 3 | 0 | 6 |
| WEB-01 acceptance | 80 | 37 | 26 | 10 | 0 | 7 |

### Integrity and stop boundary

148 project files before and after. Eight authorized governance documents and this existing report changed. All other 139 project files, including all technical files, and all 33 scoped external files retained their hashes. Persistent User/Machine PATH digests matched. Nine documentation recovery copies were verified at C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/WEB-01-owner-review-hvc2e73byx5, outside the Apache tree. No marker, PHP file, .htaccess, include, archive replacement, configuration mutation, database operation or service-control operation occurred.

**PRE-01 remains PARTIAL · SAFE WEB RUNTIME VERIFICATION BLOCKED.** No formal acceptance. The next action is review of the conditional A design and owner evidence of its effective live routing and test context. The B fallback requires explicit separate approval for both stop/start windows. DEC-014 remains mandatory and pending. DB-A01–03 remain proposed. PRE-02, PRE-03 and PSD-010 were not started.

## PRE-01-WEB-01 — Consolidated Owner Evidence Reconciliation and Gate A Continuation

### Executive decision

**PRE-01-WEB-01 — PREFLIGHT BLOCKED. GATE A — BLOCKED: NO TEMPORARY DEPLOYMENT.** Owner TEST A–G and smartphone IPv4 evidence are accepted for their point-in-time scope. They establish the XAMPP2 Apache process tree, four listener owners, ordinary IPv4/IPv6 loopback HTTP reachability, a same-LAN IPv4 test client and log-file availability. They do not establish the complete running configuration, effective candidate-path authorization, local relay absence, non-loopback IPv6 readiness or active denial-log attribution. No temporary file was created, no service was controlled and no configuration was modified.

### Owner evidence and dispositions

Source: Owner Windows PowerShell results timestamped 2026-12-07T03:46:52.5766351+06:00. Smartphone screenshot supplied approximately 03:52 local time. These are point-in-time observations.

| Evidence | Observation | Disposition and limit |
|---|---|---|
| TEST A | Main httpd PID 24324, parent 23508, XAMPP2 executable; worker PID 23308, parent 24324, same executable. Parent was xampp-control.exe PID 23508, parent 10692, XAMPP2 path. | PASS for process identity, parent and startup context at observation time. Does not prove loaded config bytes. |
| TEST B | Main selector query found no explicit selector; worker showed -d C:/newserver/xampp2/apache. | PASS for selector collection only; does not prove active main config filename, include bytes or effective policy. |
| TEST C | PID 24324 owned :: and 0.0.0.0 listeners on ports 80 and 443. | PASS for listener ownership. Wildcard binding does not prove Internet reachability or authorization behavior. |
| TEST D | No service rows matched the Apache PIDs; owner confirmed XAMPP2 Control Panel Start. | PASS for assessed startup mechanism and queried association only. |
| TEST E | No-proxy HTTP/1.1 curl to http://127.0.0.1/ and http://[::1]/ returned 302, exit 0. | PASS for ordinary loopback HTTP reachability, not marker authorization. Earlier Codex socket failures remain execution-context limitations. |
| TEST F | Ethernet IPv4 192.168.0.134/24 and link-local IPv6 fe80::c28d:7f1:704d:f26e%12; no global/ULA shown. | PASS for reported interface observations only. Do not reuse the Windows zone ID on a phone; other IPv6 paths are not excluded. |
| TEST G | access.log, error.log, httpd.pid, install.log and ssl_request.log present. | PASS for file availability only. Active request logging is not correlated; access.log time preceded TEST E. |
| Smartphone IPv4 | Screenshot and owner confirmation show XAMPP dashboard at 192.168.0.134 on same Wi-Fi. | PASS for IPv4 client readiness and ordinary dashboard reachability. Exact URL/status/source IP/log entry are not inferred. Not evidence of public Internet exposure or marker denial. |

### Configuration and authorization assessment

Owner process/controller/selectors and process creation times strengthen attribution. The XAMPP2 binary reports Apache 2.4.65 Win64, compiled defaults HTTPD_ROOT="/apache" and SERVER_CONFIG_FILE="conf/httpd.conf". The installed main and relevant included config files predate the process creation times. The XAMPP2 main config parses successfully (exit 0), with the installed include tree and default SSL vhost at *:443 using htdocs. This supports, but does not prove, which config bytes and conditionals the running process loaded. No restart or live introspection occurred. WEB-IR-F01 remains OPEN and blocking.

The candidate is absent. Checked ancestors C:\newserver, C:\newserver\xampp2 and C:\newserver\xampp2\htdocs are ordinary directories without reparse-point attributes. Existing htdocs ACL grants Authenticated Users Modify and Users Read/Execute; no ACL was changed. No htdocs-root or PSD-root .htaccess was present. Installed rules show filesystem-root Require all denied; htdocs Options Indexes FollowSymLinks Includes ExecCGI, AllowOverride All, Require all granted; a global PHP FilesMatch handler; XAMPP aliases protected by Require local; and a default SSL vhost for htdocs. No candidate Alias or rewrite was found. ProxyRequests is Off; the active AJP mapping is /examples to 127.0.0.1:8009. These are parsed on-disk facts, not proof of live effective merging. AllowOverride All alone does not establish the effective boundary. The reviewed .htaccess candidate has not been parsed at request time; PHP-specific equivalence is untested. WEB-IR-F01 and WEB-IR-F03 remain OPEN.

### Relay, IPv6 and logging

The owner reports local proxy/tunnel/relay topology UNKNOWN. Installed Apache proxy settings show ProxyRequests Off and only the unrelated /examples AJP mapping. This does not exclude a separate local process that accepts LAN traffic and reaches Apache over loopback; forwarding-header rejection would not prove its absence. WEB-IR-F02 remains OPEN and blocks Gate A.

Smartphone IPv6 capability is UNKNOWN. The only reported host IPv6 address is link-local. No non-loopback IPv6 client or conclusive route exclusion is evidenced. Do not reuse %12 on another device, install an application, change firewall/router/IPv6 settings, or classify IPv6 N/A. WEB-IR-F04 remains OPEN.

The parsed main config uses logs/error.log and logs/access.log combined for HTTP. The default SSL vhost uses those same paths through ErrorLog/TransferLog; ssl_request.log is separate. The reported access.log timestamp predates the owner root requests, so active attribution is unproved. No log was read or changed. A later check should correlate one harmless identifiable root request to only its matching access-log line and before/after file time.

### Gate A findings

| Prerequisite | Evidence | Disposition |
|---|---|---|
| Process/listener identity | Owner TEST A/C; all four sockets map to PID 24324 at observation time. | Satisfied at that time |
| Startup/selectors | Owner TEST B/D. | Satisfied for observations, not complete config attribution |
| Live configuration attribution | Matching installed tree parses and predates process, but exact loaded bytes are unknown. | BLOCKED |
| Effective override/merge and PHP authorization | Static rules inspected only; no request-time test. | BLOCKED |
| Candidate collision/path | Candidate absent; checked ancestors have no reparse attributes; inherited ACL unchanged. | Satisfied at check time; recheck before creation |
| Local relay topology | Owner says UNKNOWN; separate processes not excluded. | BLOCKED |
| Loopback readiness | Owner TEST E reached existing root over IPv4 and IPv6. | Ready for coordination; marker behavior untested |
| Non-loopback IPv4 client | Smartphone reached dashboard over same-LAN IPv4. | Ready for later marker test; denial untested |
| Non-loopback IPv6 readiness/exclusion | Smartphone capability UNKNOWN; host address shown is link-local. | BLOCKED |
| Reliable denial attribution | Configured log paths found; current active correlation absent. | BLOCKED |
| Manual recovery | Literal cleanup sequence below is prepared; owner independent execution readiness not confirmed. | Pending confirmation |
| Service control | Alternative A only; no restart/reload used or needed by this path. | Scope condition satisfied |

WEB-IR-F01 OPEN/BLOCKING: live config attribution and effective merge. WEB-IR-F02 OPEN/BLOCKING: relay topology UNKNOWN. WEB-IR-F03 OPEN for Gate B: PHP authorization equivalence untested. WEB-IR-F04 OPEN/BLOCKING: non-loopback IPv6 and denial attribution unresolved; IPv4 screenshot improves readiness only. WEB-IR-F05 OPEN: cleanup steps documented, independent owner readiness unconfirmed.

**GATE A — BLOCKED: NO TEMPORARY DEPLOYMENT.** Gate B was not entered; Gate C was not reached. No operation directory, .htaccess, marker or runtime.php exists. No request to a proposed route occurred.

### PRE01-F01 and maintenance observations

**PRE01-F01 — ACCEPTED AND CLOSED.** The owner accepts it as corrected, independently source reviewed and runtime verified. Preserve original failures, cause, correction, regression results and review. The verifier was not changed and Composer was not retested.

PRE01-IR-F01 (future legitimate Composer output-format drift) and PRE01-IR-F02 (defensive process-state access in timeout cleanup) are accepted non-blocking maintenance observations. They authorize no technical changes and do not block PRE-01. PRE01-F02–06 remain open downstream. DEC-014 remains mandatory/pending; DB-A01–03 remain proposed; PRE-01 acceptance remains pending; PRE-02, PRE-03 and PSD-010 were not started.

### Register reconciliation

The detailed register rows are synchronized with transitions already included in the latest reconciled WEB roll-up. This continuation causes no additional PASS for isolation. Prior detailed-row values are shown for traceability; current totals remain the latest totals, not a second count of these transitions.

| ID | Detailed row prior | Current | Evidence |
|---|---|---|---|
| WEB-T06 | BLOCKED | PASS | Owner TEST A process identity |
| WEB-T07 | BLOCKED | PASS | Owner TEST C listener ownership |
| WEB-T08 | PARTIAL | PARTIAL | Selector/file-time evidence improves attribution; exact loaded config remains unknown |
| WEB-T18 | BLOCKED | PASS | Current candidate/B path collision recheck |
| WEB-T19 | PARTIAL | PASS | Owner IPv4 listener ownership |
| WEB-T20 | PARTIAL | PASS | Owner IPv6 listener ownership; external IPv6 still unverified |
| WEB-AC012 | BLOCKED | PASS | Owner TEST A executable identity |
| WEB-AC013 | BLOCKED | PASS | Owner TEST C listener ownership |
| WEB-AC014 | PARTIAL | PARTIAL | Exact loaded config/effective rules not proven |
| WEB-AC026 | BLOCKED | PASS | Current operation paths absent |
| WEB-AC029 | PARTIAL | PARTIAL | IPv4 root returns 302; marker behavior untested |
| WEB-AC030 | PARTIAL | PARTIAL | IPv6 root returns 302; marker/mapped-address behavior untested |

No original or corrective supplemental status changed. The supplemental checklist is not added to totals.

| Register | Total | PASS | FAIL | BLOCKED | PARTIAL | UNVERIFIED | N/A |
|---|---:|---:|---:|---:|---:|---:|---:|
| Original PRE-01 tests | 125 | 114 | 0 | 7 | 0 | 1 | 3 |
| Original PRE-01 acceptance criteria | 206 | 193 | 0 | 6 | 3 | 0 | 4 |
| Corrective supplemental tests | 64 | 57 | 0 | 5 | 0 | 0 | 2 |
| Corrective supplemental acceptance criteria | 100 | 93 | 0 | 2 | 1 | 0 | 4 |
| WEB-01 tests | 60 | 27 | 0 | 24 | 3 | 0 | 6 |
| WEB-01 acceptance criteria | 80 | 37 | 0 | 26 | 10 | 0 | 7 |
| **Aggregate** | **635** | **521** | **0** | **70** | **17** | **1** | **26** |

Every register total equals the sum of its status counts.

### Manual recovery if a future approved deployment is interrupted

No operation-owned artifact exists now. For a future approved marker stage only, remove these exact files in order, without recursive deletion. Stop if any unexpected file is present.

~~~powershell
$operationPath = 'C:\newserver\xampp2\htdocs\__psd_web01_20261207_032726'
foreach ($name in @('runtime.php', 'marker.txt', '.htaccess')) {
    $file = Join-Path $operationPath $name
    if (Test-Path -LiteralPath $file -PathType Leaf) { Remove-Item -LiteralPath $file -Force }
    if (Test-Path -LiteralPath $file) { throw "Operation-owned file remains: $file" }
}
if (Test-Path -LiteralPath $operationPath -PathType Container) {
    if (Get-ChildItem -LiteralPath $operationPath -Force) { throw 'Directory is not empty; inspect manually.' }
    Remove-Item -LiteralPath $operationPath
}
if (Test-Path -LiteralPath $operationPath) { throw "Operation directory remains: $operationPath" }
~~~

After cleanup, check only the four canonical marker/runtime URLs for operation content and preserve interruption evidence. This procedure was not executed.

### Documentation and integrity boundary

Before edits, 148 project files were inventoried, including 139 protected files and nine authorized documentation files. Nine recovery copies were hash-verified outside served roots and XAMPP installations at C:\Users\mhamu\.codex\visualizations\2026\12\05\01a2484b-f403-77f3-9b3e-fdddecfdd7bc\PRE01-WEB-01-owner-reconcile-20261207-6accd66a. The baseline includes 33 scoped external hashes and User/Machine PATH hashes. Final comparison is recorded after synchronization.

No technical file, server configuration, XAMPP1 file, hosts file, persistent PATH, database, firewall or service state was changed. No temporary route or final workspace export was created. Because Gate A is blocked, the export is deferred; the earlier reviewed archive remains untouched.

### Targeted owner evidence needed

Do not repeat TEST A–G or the screenshot. To materially advance Gate A, provide one bounded follow-up:

1. Return a read-only inventory only of TCP listeners on loopback, wildcard and the reported LAN interfaces: local address/port, PID, process name, parent PID and executable path. Do not return command lines, environment, credentials or unrelated network information. Identify any process that can accept LAN traffic and relay to Apache through loopback. If uncertain, say so. This addresses WEB-IR-F02; an unknown relay remains a blocker.
2. State whether any controlled client can reach the host over non-loopback IPv6 without installing software or changing network settings. If yes, provide the scoped address method without reusing Windows %12 on the client. If no, provide only the relevant Ethernet IPv6 scope/address evidence. This addresses WEB-IR-F04 and WEB-T34/WEB-AC032; unknown remains blocked.
3. Correlate one harmless identifiable root GET with the configured HTTP access log; return only its matching line and before/after file time, never a full log. Use a unique token in User-Agent and query string, then check only matching lines. Do not change logging or create a marker. This addresses denial attribution and readiness.

These checks cannot alone establish effective candidate authorization. Do not create marker/diagnostic until live config, merging, relay assessment, test readiness, recovery readiness and Gate A are satisfied. No additional authorization is requested for already approved Alternative A.

PRE-01-WEB-01 remains blocked at Gate A. PRE-01 is not accepted. Downstream decisions and task gates remain unchanged.

### Final integrity verification — 2026-12-07

After documentation synchronization, the workspace still contained 148 files with no additions or deletions. Exactly the nine authorized documentation files listed above changed. All 139 protected project files, including every technical file, retained their baseline SHA-256 and byte sizes. All 33 scoped external file hashes and both persistent PATH hashes matched. All nine recovery copies matched their original hashes and remain outside served roots and both XAMPP installations. The three approved candidate A/B locations were absent. No technical file or external environment configuration changed. No archive was created because Gate A did not pass.

### Exact bounded owner actions before reassessing Gate A

Do not repeat TEST A–G. The following additions are read-only or use one harmless GET to the existing root; they do not create files, alter configuration or touch a marker.

1. For WEB-IR-F02, inspect only TCP listeners on loopback, wildcard and the already reported LAN addresses. This deliberately omits command lines and unrelated process metadata:

~~~powershell
$hostAddresses = @('127.0.0.1', '::1', '0.0.0.0', '::', '192.168.0.134', 'fe80::c28d:7f1:704d:f26e%12')
$processes = Get-CimInstance Win32_Process -Property ProcessId, ParentProcessId, Name, ExecutablePath
$listeners = Get-NetTCPConnection -State Listen |
    Where-Object { $hostAddresses -contains $_.LocalAddress }
$rows = foreach ($listener in $listeners) {
    $process = $processes | Where-Object ProcessId -eq $listener.OwningProcess | Select-Object -First 1
    [pscustomobject]@{
        LocalAddress = $listener.LocalAddress
        LocalPort = $listener.LocalPort
        ProcessId = $listener.OwningProcess
        ProcessName = $process.Name
        ParentProcessId = $process.ParentProcessId
        ExecutablePath = $process.ExecutablePath
    }
}
$rows | Sort-Object LocalPort, LocalAddress | Format-Table -AutoSize
~~~

Return only listeners plausibly capable of proxying, tunnelling, relaying or forwarding a LAN request into Apache over loopback, plus any uncertainty. Do not state NONE if the process/path evidence does not support that conclusion. This scope is relevant because wildcard-bound local listeners may accept a non-loopback connection on other ports.

2. For WEB-IR-F04, report whether an existing controlled client can use the host over non-loopback IPv6 without installing software or changing settings. If needed, return only the Ethernet IPv6 address-scope fields:

~~~powershell
Get-NetIPAddress -InterfaceAlias 'Ethernet' -AddressFamily IPv6 |
    Select-Object IPAddress, PrefixLength, AddressState, PrefixOrigin
~~~

Do not reuse the host's %12 zone on another device. If there is no usable existing client/address path, state that; retain the IPv6 blocker.

3. For active-log attribution, run one harmless root GET and return only the unique matching access.log line and before/after metadata:

~~~powershell
$token = 'PSD-WEB01-LOGCHECK-20261207-034700'
$log = 'C:\newserver\xampp2\apache\logs\access.log'
$before = Get-Item -LiteralPath $log | Select-Object Length, LastWriteTimeUtc
curl.exe --noproxy "*" --http1.1 --connect-timeout 3 --max-time 5 -sS -o NUL -w 'status=%{http_code}' -A $token "http://127.0.0.1/?psd_web01_logcheck=$token"
$curlExit = $LASTEXITCODE
$match = Select-String -LiteralPath $log -SimpleMatch $token | Select-Object -Last 1
$after = Get-Item -LiteralPath $log | Select-Object Length, LastWriteTimeUtc
"curl_exit=$curlExit"
$before
$match
$after
~~~

Expected evidence is the request status/exit, a matching line (if this log is active for the route), and before/after file length/time. Do not provide a complete log or change logging. A missing match leaves attribution unresolved.

These checks can improve readiness but do not prove the live effective authorization boundary. Do not create the marker or PHP diagnostic unless every Gate A condition is established.


## PRE-01-WEB-01 — Final Alternative A Feasibility Assessment and Owner Evidence Reconciliation

### Definitive outcome

**IMMEDIATE WEB-RUNTIME VERIFICATION — CURRENTLY IMPRACTICAL; FORMAL DEFERRAL RECOMMENDED (Outcome D).** Alternative A does not satisfy Gate A and cannot create a marker or PHP diagnostic. Alternative B adds global configuration changes and two shared-service Stop/Start pairs, yet does not resolve relay uncertainty, non-loopback IPv6 test availability, or request-effective authorization. It is not recommended. A separate Apache/listener can test an equivalent PHP integration, but cannot establish the state of the currently running Apache. No alternative is executed.

Owner-executed A–J evidence was architect-reviewed in this assessment and accepted as scoped point-in-time observation; Codex did not repeat owner-only runtime collection. It is not counted as eleven new register rows. No criteria are waived. PRE-01 acceptance remains PENDING; PRE-02, PRE-03 and PSD-010 remain GATED. DEC-014 remains mandatory/pending; DB-A01–03 remain proposed. PRE01-F01 stays accepted and closed; PRE01-IR-F01/02 accepted non-blocking; PRE01-F02–06 remain open downstream.

### Owner evidence A–J

A–G source timestamp: 2026-12-07T03:46:52.5766351+06:00. TEST J token records 2026-12-07 04:32:42 +0600. All evidence is time-bound.

| Test | Evidence and collection disposition | Limit |
|---|---|---|
| A | PASS: Apache main PID24324, parent23508; worker PID23308, parent24324; XAMPP2 process tree. | Does not prove loaded config bytes. |
| B | PASS: selector collection; worker had -d C:/newserver/xampp2/apache, main had no explicit selector in supplied query. | Does not prove exact live config or effective rules. |
| C | PASS: PID24324 owned wildcard IPv4/IPv6 TCP 80/443. | Binding is not authorization or public-reachability proof. |
| D | PASS: no matching service row; owner identified XAMPP Control Panel Start. | Limited to queried processes/time. |
| E | PASS: root returned 302 over 127.0.0.1 and ::1; curl exit 0. | Existing root only; marker behavior untested. Historical Codex socket failures remain execution-context limitations. |
| F | PASS: Ethernet IPv4 192.168.0.134/24 and link-local IPv6 observed. | No client IPv6 capability established. |
| G | PASS: access/error/pid/install/SSL log files present. | Presence alone did not prove active logging; TEST J now correlates a harmless root request. |
| H | PASS: inventory collected. Apache PID24324 wildcard 80/443; MariaDB PID24264 wildcard 3306; AnyDesk PID4804 wildcard 7070; WsToastNotification PID14724 IPv4 wildcard 8090; Code.exe PIDs31880/14700 loopback 59123/61184; System PID4 loopback 1001; other Windows/ASUS/local listeners present. | Some paths truncated. No named ngrok/Cloudflare Tunnel/Nginx appeared, but outbound-only/application relay is not excluded. AnyDesk is owner-declared desktop-only, not verified forwarding-disabled. VS Code forwarding/tunnel UNKNOWN. WsToast identity/path incomplete. Local-relay exclusion PARTIAL, not disproved nor demonstrated. |
| I | PASS: Ethernet IPv6 fe80::c28d:7f1:704d:f26e%12/64, Preferred, WellKnown; query returned no global/ULA. | Link-local may work on-segment. Do not reuse %12 on another device. Smartphone non-loopback IPv6 remains UNKNOWN. |
| J | PASS: harmless root GET token PSD-WEB01-LOGCHECK-20261207-043242, HTTP302, curl exit0; access.log line2231 matched client 127.0.0.1, GET HTTP/1.1, status302, request time 07/Dec/2026:04:32:42 +0600 and token in query/User-Agent. File grew 559922 to 560084 bytes (+162); UTC mtime 22:31:42 to 22:32:42. | Proves active access logging for this root request only, not marker denial, error-log attribution or authorization cause. |

Smartphone IPv4 remains PASS for same-LAN ordinary dashboard reachability at 192.168.0.134. Screenshot does not establish HTTP status or source IP. It proves client readiness only, not isolation or public exposure.

### Findings and gates

| Finding | Disposition | Alternative scope |
|---|---|---|
| WEB-IR-F01 effective config/merge | Partially resolved; OPEN and Gate A blocking. Process/controller/selectors, timestamps, and successful installed-config parse support XAMPP2 attribution. Installed tree shows htdocs/default SSL context, root deny, htdocs grant/AllowOverride All, global PHP handler, local-only aliases. None proves exact loaded bytes, conditional includes or request-effective merge. PHP equivalence untested. | A could test effective behavior only after Gate A prerequisites; exact running attribution remains. B adds config attribution burden/restart and still needs request tests. Both blocked. |
| WEB-IR-F02 local relay | Partially resolved; OPEN and Gate A blocking. ProxyRequests Off and /examples AJP are static parsed facts. H adds listeners; no direct relay demonstrated. VS Code runtime state UNKNOWN, WsToast identity incomplete, AnyDesk desktop-only owner statement does not prove capability disabled. | A and B share this gap. A global include/restart cannot resolve an independent relay. |
| WEB-IR-F03 PHP authorization | Unresolved; Gate B not reached. No marker-to-PHP rule equivalence test. | Applies to A and B after safe marker stage. |
| WEB-IR-F04 external client/denial evidence | Partially resolved; OPEN and Gate A blocking. Smartphone IPv4 ready; TEST I only link-local; TEST J logs harmless root request. No marker denial or IPv6 test/exclusion. | A and B both require meaningful non-loopback tests or reviewed exclusion plus request-specific server-side attribution. |
| WEB-IR-F05 cleanup readiness | Partially resolved. Existing procedure removes PHP first, preserves authorization until PHP absence, then marker/auth file, removes directory only if empty, and checks filesystem/URL absence. No recursive unrelated deletion. | Applicable to both. Procedure is documented; actual operational exercise awaits authorized artifacts. No repeated general acknowledgment requested. |

| Gate A condition | Evidence / remaining gap | Result |
|---|---|---|
| Process/listener and loopback | A–E; identity and ordinary root responses established at time. | Satisfied for recorded scope |
| Exact loaded configuration/effective merge | Selectors and installed parse only; loaded bytes, includes and request-time merge unproven. | BLOCKED |
| Candidate path/ACL | Prior bounded inspection; no artifact. | Recheck immediately before any future creation |
| Relay exclusion | H inventory; runtime VS Code UNKNOWN; WsToast identity partial. | BLOCKED; no relay proved |
| Non-loopback IPv4 denial | Smartphone reaches ordinary dashboard; marker denial untested. | BLOCKED |
| Non-loopback IPv6 denial/exclusion | Only host link-local observed; phone capability UNKNOWN. | BLOCKED, not N/A |
| Denial attribution | J proves root log only. | BLOCKED for marker |
| Recovery | Ordered manual process documented; no lifecycle exercise. | PARTIAL |

**GATE A — BLOCKED: ALTERNATIVE A NOT CURRENTLY EXECUTABLE.** No marker, .htaccess, endpoint or diagnostic exists. Gate B was not reached; Gate C was not reached.

### Comparative feasibility

| Option | Fidelity and security | IPv4/IPv6, relay and config gaps | Interruption/change and recovery | Decision |
|---|---|---|---|---|
| Alternative A, no reload | Could verify current Apache if the active override and route context were established; candidate rule untested. | IPv4 client available; non-loopback IPv6 unknown; relay and effective config unresolved. | Avoids global config/service change; manual file cleanup ready but not exercised. Existing conditional authority is gate-dependent. | Currently infeasible; Gate A blocks. |
| Alternative B, isolated mapping | Verifies current Apache after changing configuration, but serves changed context. | Does not create IPv6 client or exclude local relays; still needs route, PHP and denial tests. | Exact backup/diff, syntax checks, maintenance window, two Stop/Start pairs; separate explicit approval for activation and restoration; shared sites interrupted. | Not recommended; same material blockers plus added risk. |
| Separate loopback-only Apache/PHP | Equivalent separate runtime only; does not measure current Apache PID/configuration. | Can test loopback, but not required non-loopback denial or current relays/config. | New process/config/lifecycle authorization and recovery needed. | Not a valid substitute for current objective. |
| Formal deferral | Preserves unknowns and avoids temporary exposure. | Future suitable IPv4/IPv6 client and scoped evidence still required. | Governance-only now; no service/config changes. | Preferred. |

Alternative B is not recommended: it adds shared-service interruption and global configuration risk but cannot solve the same IPv6/client and relay gaps. A separate server is not a substitute for live Apache verification. The proportionate path is formal deferral, followed by a specifically approved prerequisite sequence only if the owner accepts a roadmap dependency exception.

### Formal deferral and roadmap proposal (owner approval required)

Unresolved mandatory requirements are exact live Apache authorization merge and PHP handler behavior; adequate relevant relay assessment; non-loopback IPv4 marker denial; non-loopback IPv6 denial or reviewed exclusion; request-specific denial attribution; Gate B web SAPI, loaded INI/search path, extension directory, all required/feature modules and OPcache; then cleanup and Gate C. None is passed by inference.

Risk context: Apache wildcard IPv4/IPv6 serves the dashboard and the same-LAN phone reached it; MariaDB also has wildcard listeners. This is not evidence of public Internet access or a direct relay. PRE01-F04 remains open. Keep sensitive project files out of served roots until PRE-02 passes; no application install has occurred.

Proposed future sequence, not approved: preserve completed PRE-01 evidence; formally defer only WEB-01 criteria; separately authorize a limited PRE-02 root-exposure protection operation with harmless fixtures and its own backup/recovery gates; establish protected boundary and suitable IPv4/IPv6 testing/attribution; resume WEB-01 and complete PRE-01 acceptance; only then resume PRE-03 and separately authorized PSD-010. This is circular under current governance: PRE-02 hard-depends on accepted PRE-01 and diagrams require PRE-01→PRE-02. Owner must expressly approve any limited exception and revised dependency before work. PRE-02 itself requires server authorization and root/alias/vhost inventory. No dependency changed and no PRE-02 work started.

A later approved evidence window would need only bounded items, not A–J repetition: runtime forwarding/relay state and WsToast identity without credentials/unrelated process data; a controlled non-loopback IPv6 client or reviewed exclusion; scoped effective config attribution; then Gate A marker tests, followed by Gate B/C. If those cannot be obtained safely, retain deferral and blocked criteria.

### Register reconciliation, totals and individual disposition

H/I/J are evidence events, not new register entries. Individual status review:

| Official ID | Prior to current | Evidence and limitation |
|---|---|---|
| WEB-T06/T07, WEB-AC012/013 | PASS to PASS | A/C/H identity and listener inventory; point-in-time, no relay proof. |
| WEB-T08, WEB-AC014 | PARTIAL to PARTIAL | B and installed parse support context; exact loaded bytes/merge unknown. |
| WEB-T10 | PASS to PASS | E/J root reachability and request-specific access.log; not denial request. |
| WEB-T19/T20 | PASS to PASS | C listener ownership; not route isolation. |
| WEB-T24 / WEB-AC037 | PASS / BLOCKED unchanged | H inventory, AnyDesk owner statement, VS Code UNKNOWN and WsToast incomplete; no relay demonstrated, exclusion open. |
| WEB-T34 / WEB-AC032 | BLOCKED to BLOCKED | I link-local-only query result; non-loopback client/path remains unknown. |
| WEB-AC031 | BLOCKED to BLOCKED | Phone supports IPv4 client readiness; marker denial untested. |
| WEB-AC038/039 | PARTIAL to PARTIAL | Static design/rules considered; live header trust and merge untested. |
| WEB-T58–60 / WEB-AC075–078 | PASS to PASS, pending final integrity below | Recalculate against same scoped manifests; no broader claim. |

No official status transitioned because of H/I/J. No duplicate rows added. Historical truncated SQL mode evidence remains preserved; complete owner evidence later resolved its evidentiary limitation. PRE01-F02 remains open downstream.

| Register | Total | PASS | FAIL | BLOCKED | PARTIAL | UNVERIFIED | N/A |
|---|---:|---:|---:|---:|---:|---:|---:|
| Original PRE-01 tests | 125 | 114 | 0 | 7 | 0 | 1 | 3 |
| Original PRE-01 acceptance | 206 | 193 | 0 | 6 | 3 | 0 | 4 |
| Corrective supplemental tests | 64 | 57 | 0 | 5 | 0 | 0 | 2 |
| Corrective supplemental acceptance | 100 | 93 | 0 | 2 | 1 | 0 | 4 |
| WEB-01 tests | 60 | 27 | 0 | 24 | 3 | 0 | 6 |
| WEB-01 acceptance | 80 | 37 | 0 | 26 | 10 | 0 | 7 |
| **Aggregate** | **635** | **521** | **0** | **70** | **17** | **1** | **26** |

Every row sums to total. No readiness gate is passed.

### Integrity, export and owner decision

Before documentation changes, 148 workspace files were inventoried and nine authorized documents backed up outside served roots and XAMPP installations. Only those nine governance files/report were updated. Final workspace, 139 protected project hashes, 33 scoped external hashes and User/Machine PATH hashes are verified below. No credentials or unrelated external configuration are in the workspace snapshot.

Recommended owner decision: authorize governance-only review of a narrowly scoped PRE-02 prerequisite exception, without yet changing dependencies or executing PRE-02; alternatively keep the hard dependency and defer until strict PRE-01 conditions are met. No additional technical correction was identified requiring authorization.

Proposed authorization (review only; not granted):

> I authorize documentation-only preparation and review of a narrowly scoped PRE-02 HTTP exposure-protection prerequisite before formal PRE-01 acceptance. This does not change any dependency and authorizes no PRE-02 execution, fixtures, new-path requests, configuration/service change, or WEB-01 deployment. Each such operation requires separate explicit authorization and its existing gates. PRE-01, PRE-02, PRE-03 and PSD-010 remain unaccepted/unstarted until their evidence and approvals are completed.



### Final integrity and blocked-state snapshot

Final inventory contains 148 workspace files. The nine authorized governance documents/report changed; all 139 other project files, including technical files, match the pre-edit SHA-256 and byte counts. The 33 previously scoped external files, including selected Apache/PHP/phpMyAdmin/MariaDB/XAMPP1/hosts evidence, match the prior baseline. Persistent User and Machine PATH digests match. Nine pre-edit documentation recovery copies match the pre-edit manifest. The reviewed A/B candidate paths and B include are absent. Scope does not include uninspected machine state, arbitrary external files, or runtime config loaded bytes.

No temporary diagnostic or marker exists. No Apache, PHP, phpMyAdmin, MariaDB, firewall, router, IPv6, hosts, PATH, XAMPP1, database, software, or service-control change occurred.

Blocked-state workspace snapshot: C:/Users/mhamu/.codex/visualizations/2026/12/05/01a2484b-f403-77f3-9b3e-fdddecfdd7bc/PRE01-WEB-01-final-feasibility-20261207-044338/PSD-PRE-01-WEB-01-FINAL-FEASIBILITY-BLOCKED-WORKSPACE.zip. The external manifest and verification record identify its SHA-256 and confirm 148 entries correspond exactly to the final workspace manifest. The reviewed historical archive was not overwritten. The ZIP is evidence of this blocked assessment, not successful execution or PRE-01 acceptance.


### PRE-02-P01 design and formal WEB-01 deferral

The Project Owner accepted WEB-01 Outcome D and formally deferred unresolved verification with its existing criterion statuses. PRE-01 acceptance remains pending. PRE-02-P01 is a documentation-only proposal for owner review. Full PRE-02, PRE-03 and PSD-010 remain gated. See the [design and decision package](pre-02-p01/README.md).
