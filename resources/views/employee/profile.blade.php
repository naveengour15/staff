@extends('layouts.admin')

@section('title', 'My Profile & Documents')
@section('page-title', 'My Profile & Documents')
@section('page-sub', 'View and manage your documents')

@section('content')
<style>

</style>

{{-- Employee Profile Info --}}
  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
      <span class="card-hdr-title">👤 Personal Information</span>
      <button type="button" id="personal-info-toggle" class="btn btn-secondary btn-sm" onclick="togglePersonalInfo()" aria-expanded="true">
        Hide Details
      </button>
    </div>
    <div class="card-body" id="personal-info-body" style="display:none;">
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:15px;">
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Full Name</div>
          <div style="font-weight:600;margin-top:4px;">{{ $employee->full_name }}</div>
        </div>
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Employee Code</div>
          <div style="font-weight:600;margin-top:4px;">{{ $employee->employee_code }}</div>
        </div>
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Email</div>
          <div style="font-weight:600;margin-top:4px;">{{ $employee->email }}</div>
        </div>
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Phone</div>
          <div style="font-weight:600;margin-top:4px;">+91 {{ $employee->phone ?? 'N/A' }}</div>
        </div>
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Department</div>
          <div style="font-weight:600;margin-top:4px;">{{ $employee->department ?? 'N/A' }}</div>
        </div>
        <div style="background:var(--g1);padding:12px;border-radius:6px;">
          <div style="font-size:11px;color:var(--muted);">Position</div>
          <div style="font-weight:600;margin-top:4px;">{{ $employee->position ?? 'N/A' }}</div>
        </div>
      </div>
    </div>
  </div>

  
  {{-- Policy Agreements --}}
  <div class="card" style="margin-bottom:20px;">
    <div class="card-hdr" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
      <span class="card-hdr-title">📄 Policy Agreements</span>
      <button type="button" id="policy-agreements-toggle" class="btn btn-secondary btn-sm" onclick="togglePolicyAgreements()" aria-expanded="true">
        Hide Details
      </button>
    </div>
    <div class="card-body" id="policy-agreements-body">
      @if($compliances && $compliances->tnc_signed == 0)   
      {{-- ========== PAGE 1: TERMS & CONDITIONS ========== --}}
      <div class="page active" id="page-1">
        <div class="card">
          <div class="card-header">
            <div class="icon">📑</div>
            <div>
              <h2>Terms & Conditions of Employment</h2>
              <p>Please read all terms carefully before proceeding</p>
            </div>
          </div>
          <div class="card-body">

            <!-- Contact Info Banner -->
            <div style="background:var(--black);border-radius:10px;padding:16px 20px;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:20px;align-items:center;">
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:20px;">📧</span>
                <div>
                  <div style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">Official Email</div>
                  <div style="color:var(--yellow);font-weight:700;font-size:13px;">{{ $tenant->email ?? '' }}</div>
                </div>
              </div>
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:20px;">📞</span>
                <div>
                  <div style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">HR Team</div>
                  <div style="color:var(--yellow);font-weight:700;font-size:13px;">+91 {{ $tenant->phone ?? '' }}</div>
                </div>
              </div>
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:20px;">📍</span>
                <div>
                  <div style="font-size:10px;color:rgba(255,255,255,0.5);text-transform:uppercase;letter-spacing:0.5px;">Registered Office</div>
                  <div style="color:rgba(255,255,255,0.85);font-size:12px;">{{ $tenant->address ?? '' }}</div>
                </div>
              </div>
            </div>

            <div class="policy-scroll" id="tnc-scroll" onscroll="checkScroll('tnc')">

              <h3>I. JOB POSITION & WORK HOURS</h3>
              <p>This is a full-time position requiring approximately <strong>48 hours per week</strong>. The regular weekly schedule will be rotational and decided by the reporting manager. The employment is at will, allowing either party to terminate it at any time, with or without cause. This document supersedes all prior representations, and any change to "at-will" status requires a written agreement signed by the employee and an authorised officer of {{ getTenantName() }}.</p>

              <h3>II. COMPENSATION</h3>
              <p>The salary offered will be as specified in the Offer Letter issued to the employee, to be paid monthly (in-hand, without deductions unless mandated by applicable law). Travel Allowance will be as per the Travel Allowance Policy and subject to prior approval from the reporting manager.</p>

              <h3>III. INCENTIVES AND APPRAISAL POTENTIAL</h3>
              <p>Employees are eligible for incentives and appraisals yearly, reviewed every six months per management criteria and Board approval. The target increment is <strong>8%–15%</strong> of the base salary. First-year incentives are prorated. Payments apply in the next cycle if the employee remains employed. <strong>Board decisions are final and binding.</strong></p>

              <h3>IV. KEY RESPONSIBILITY AREAS (KRA)</h3>
              <ul>
                <li>Develop and onboard channel partners in the assigned territory.</li>
                <li>Manage and support the sales/operations team to achieve business objectives.</li>
                <li>Deliver monthly targets as shared by the reporting manager.</li>
                <li>Maintain accurate records and timely reporting as required.</li>
                <li>Represent {{ getTenantName() }} professionally in all client interactions.</li>
              </ul>

              <h3>V. PROBATION PERIOD</h3>
              <p>Employment will be subject to a probationary period of <strong>90 (ninety) days</strong>, during which performance and suitability for the role will be evaluated. Upon successful completion, the employee will be confirmed as a full-time employee of {{ getTenantName() }}.</p>

              <h3>VI. TERMINATION AND SEPARATION POLICY</h3>
              <p><strong>During Probation:</strong> Employment may be terminated at any time during probation without notice or compensation. Employees may resign with one week's notice.</p>
              <p><strong>Confirmed Employees:</strong> Permanent employees may resign with one month's notice. Immediate Termination ("Termination for Cause") applies to: proven misconduct or harassment, negative background verification, damage to company property or reputation, documented performance issues, and unauthorized financial dealings.</p>

              <h3>VII. FULL AND FINAL SETTLEMENT (FNF) POLICY</h3>
              <div style="background:#FFF3F3;border:1.5px solid #FFCDD2;border-left:4px solid var(--red);border-radius:8px;padding:12px 16px;margin:8px 0;">
                <strong style="color:var(--red);">⚠️ Important:</strong> If an employee leaves the organisation <strong>without completing a minimum of 14 (fourteen) working days</strong> from the date of resignation or separation notice, the Full and Final Settlement (FNF) <strong>will not be processed</strong>. No dues, pending salary, or reimbursements will be released in such cases, irrespective of the reason for early departure.
              </div>

              <h3>VIII. SALARY CYCLE POLICY</h3>
              <div style="background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:8px;padding:12px 16px;margin:8px 0;">
                <strong style="color:#3B5BDB;">📅 Note:</strong> If an employee joins {{ getTenantName() }} <strong>after the 20th of any calendar month</strong>, their salary for that month <strong>will not be processed in the current salary cycle</strong>. The first salary will be processed in the <strong>following month's salary cycle</strong>, inclusive of any prorated amount for the joining month.
              </div>

              <h3>IX. AGREEMENT & ENFORCEMENT</h3>
              <p>This agreement supersedes all prior agreements and representations. It can only be modified in writing by both parties. The employee must formally accept this offer within the deadline specified in their individual Offer Letter, after which the offer will lapse.</p>
              <p>This document constitutes part of the entire agreement between the employee and {{ getTenantName() }}, and is governed by the <strong>laws of India</strong>.</p>

              <h3>X. FUTURE COMMUNICATIONS & POLICY UPDATES</h3>
              <div style="background:#F0F4FF;border:1.5px solid #BFD0FF;border-left:4px solid #3B5BDB;border-radius:8px;padding:12px 16px;margin:8px 0;">
                <strong style="color:#3B5BDB;">📧 Communication Policy:</strong> All future official communications, policy updates, HR notices, salary revisions, and amendments to employment terms will be sent exclusively to the employee's <strong>registered email address</strong>. The employee is responsible for keeping their registered email active and regularly checking it. {{ getTenantName() }} shall not be liable for any consequence arising from the employee's failure to read official communications sent to their registered email.
              </div>

              <h3>XI. DISPUTE RESOLUTION</h3>
              <div style="background:#FFF8E7;border:1.5px solid #FFE082;border-left:4px solid #F5C400;border-radius:8px;padding:12px 16px;margin:8px 0;">
                <strong style="color:#7A5C00;">⚖️ Dispute Resolution:</strong> Any grievance, complaint, or dispute arising in connection with employment, compensation, conduct, or separation must be raised <strong>in writing via email to <a href="mailto:support@chaloonline.in" style="color:#C49A00;">{{ $tenant->email ?? '' }}</a></strong>. Disputes raised verbally or through any other channel will not be officially recognised or processed. {{ getTenantName() }} will acknowledge and respond to all email disputes within <strong>7 working days</strong>. If unresolved, the matter shall be escalated to arbitration as per the Arbitration and Conciliation Act, 1996, with jurisdiction in Indore, Madhya Pradesh.
              </div>

              <h3>XII. BACKGROUND VERIFICATION</h3>
              <p>Employment at {{ getTenantName() }} is subject to satisfactory background verification, including but not limited to educational credentials, previous employment records, and police/character verification. Any negative finding during background verification may result in immediate termination without notice or compensation.</p>

              <h3>XIII. CONFIDENTIALITY & DATA PRIVACY</h3>
              <p>All employee information collected during the onboarding process is handled in accordance with applicable data protection laws. The information will be used solely for employment-related purposes and will not be shared with third parties without the employee's consent, except as required by law.</p>

            </div>
            <div class="scroll-prompt" id="tnc-scroll-prompt">↓ Scroll to read all terms before accepting</div>

            <div class="agree-box" id="tnc-agree-box" style="opacity:0.5;pointer-events:none;">
              <input type="checkbox" id="tnc-agree" onchange="updateAgreement()">
              <label for="tnc-agree">I, <strong id="tnc-name-display">{{ $employee->full_name }}</strong>, have read and fully understood all the Terms & Conditions of Employment mentioned above, including the FNF policy, salary cycle policy, dispute resolution procedure, and future communication policy. I agree to be bound by all terms herein.</label>
            </div>

            <div class="future-changes-notice" style="margin-top:14px;">
              <span style="font-size:16px;">📧</span>
              <div>
                <strong>Communication &amp; Dispute Notice:</strong> You acknowledge that all future HR communications and policy changes will be sent to your <strong>registered email address</strong>. All disputes must be raised via email to <strong>{{ $tenant->email ?? '' }}</strong>. HR contact: <strong>+91 78801 34001</strong>.
              </div>
            </div>

        
        <div class="form-nav">
          {{-- <button class="btn btn-secondary" onclick="prevPage(2)">← Back</button> --}}
          <div class="right">
            <button class="btn btn-primary save-agreement" id="tnc-next" disabled>Submit  →</button>
          </div>
        </div>
        </div>
        </div>
      </div> 
      @elseif($compliances && $compliances->tnc_signed == 1)
      <div class="alert alert-success" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:20px;">✅</span>
        <div>
          <strong>Terms & Conditions Accepted</strong>
        </div> 
      </div>  
      @endif

      @if($compliances && $compliances->nda_signed == 0)
      {{-- ========== PAGE 2: NON-COMPETENCE & NON-DISCLOSURE AGREEMENT ========== --}}
      <div class="page active" id="page-2">
        <div class="card">
          <div class="card-header">
            <div class="icon">🔏</div>
            <div>
              <h2>Non-Competence & Non-Disclosure Agreement</h2>
              <p>Read the complete agreement before signing</p>
            </div>
          </div>
          <div class="card-body">
            <div class="policy-scroll" id="nda-scroll" onscroll="checkScroll('nda')">
              <h3>NON COMPETENCE AND NON-DISCLOSURE AGREEMENT</h3>
              <p>This Non Competence and Non-Disclosure Agreement (hereinafter referred to as this "Agreement") is made between <strong>{{ getTenantName() }}</strong>, a firm registered in Indore having its registered office at 83A Narendra Tiwari Marg, Sudama Nagar, Indore 452010, Madhya Pradesh, India (hereinafter referred to as the "Company") and the Employee (hereinafter referred to as the "Employee").</p>

              <h3>WHEREAS:</h3>
              <p>1. The Company is in the business of IT software development and sales.</p>
              <p>2. The Company has acquired confidential property, information and trade secrets which it desires to keep confidential.</p>
              <p>3. The Company undertakes several assignments on behalf of clients that involve the development of Intellectual Property and which also entail confidentiality obligations.</p>
              <p>4. The Company wishes to safeguard its goodwill, business and proprietary information to which the Employee may have access.</p>
              <p>5. The Company desires to engage the Employee on the terms and conditions set forth in this Agreement.</p>

              <h3>DEFINITIONS</h3>
              <p><strong>"Confidential Information"</strong> includes but is not limited to: Customer data, Distribution data, Manufacturing data, Supplier's data, Business data, Software data, Research and development data, Financial data, original information supplied by the Company, and any business or technical information relating to the Company.</p>
              <p><strong>"Intellectual Property"</strong> includes all patents, trade marks, business processes, domain names, works of authorship, designs, utility models, copyrights whether registered or unregistered, all processes, inventions, ideas, programs, codes, software, algorithms, discoveries, correspondence, trade secrets, databases, know-how, creations or improvements.</p>
              <p><strong>"Competitor"</strong> means and includes all such Persons whether domestic or foreign, which carry on or which are likely to carry on similar Business.</p>

              <h3>NON-COMPETITION AND NON-SOLICITATION</h3>
              <p>During the term of employment and for a period of <strong>one (1) year</strong> following the Termination Date, the Employee shall not, directly or indirectly:</p>
              <ul>
                <li>Own or operate in India a business in competition with the business of the Company</li>
                <li>Solicit employment of or advise any other employee of the Company to terminate their contract</li>
                <li>Contact any existing or prospective clients of the Company to entice them away from the Company or to damage their business relationship with Company</li>
              </ul>

              <h3>CONFIDENTIALITY</h3>
              <p>The Employee shall not disclose, at any time, to any Person or Competitor any Confidential Information, except in accordance with any written exception made by the Company. The Employee may disclose Confidential Information where compelled to do so by any government, judicial or quasi-judicial authority, provided that reasonable notice is given to the Company beforehand.</p>

              <h3>INTELLECTUAL PROPERTY</h3>
              <ul>
                <li>All Intellectual Property conceived, discovered, or made by Employee during the course of employment shall be promptly disclosed in writing to the Company.</li>
                <li>All rights in the Intellectual Property shall belong to the Company immediately upon the formation of such rights.</li>
                <li>The Employee irrevocably assigns to the Company all Intellectual Property in all works developed during employment.</li>
                <li>The Employee explicitly waives all moral rights in any works developed for the Company.</li>
              </ul>
              <p>In the event the Company is held liable for violation of any Intellectual Property rights by the Employee, the Employee undertakes to indemnify the Company against all losses, liabilities, claims, actions, costs and expenses.</p>

              <h3>DISPUTE RESOLUTION</h3>
              <p>All disputes shall be resolved through discussion and if unresolved within fifteen (15) days, by arbitration in accordance with the Arbitration and Conciliation Act, 1996. All hearings shall be held in Indore, India.</p>

              <h3>GOVERNING LAW</h3>
              <p>This Agreement shall be governed by and construed in accordance with the laws of India. The Employee irrevocably submits to the exclusive jurisdiction of competent courts in Indore, Madhya Pradesh.</p>

              <h3>MISCELLANEOUS</h3>
              <p><strong>Entire Agreement:</strong> This Agreement constitutes the entire agreement and shall supersede all prior negotiations, discussions, and understandings.</p>
              <p><strong>Amendments:</strong> No change shall be effective unless made in writing and signed by all signatories.</p>
              <p><strong>Severability:</strong> If any provision is held invalid, the remainder of this Agreement shall not be affected.</p>
            </div>
            <div class="scroll-prompt" id="nda-scroll-prompt">↓ Scroll to read the complete agreement before accepting</div>

            <div class="agree-box" id="nda-agree-box" style="opacity:0.5;pointer-events:none;">
              <input type="checkbox" id="nda-agree" onchange="updateAgreement()">
              <label for="nda-agree">I, <strong id="nda-name-display">{{ $employee->full_name }}</strong>, have read and fully understood this Non-Competence & Non-Disclosure Agreement. I hereby agree to be bound by all terms and conditions herein, understanding this constitutes a legally binding contract under Indian law.</label>
            </div>
            <div class="future-changes-notice">
              <span style="font-size:16px;">📧</span>
              <div>
                <strong>Future Amendments Notice:</strong> {{ getTenantName() }} reserves the right to amend this Agreement at any time. Any modifications will be communicated to you at your <strong>registered email address</strong> at least 7 days prior to taking effect. Continued employment after the effective date constitutes acceptance of the revised terms.
              </div>
            </div>
      
        <div class="form-nav">
          {{-- <button class="btn btn-secondary" onclick="prevPage(3)">← Back</button> --}}
          <div class="right">
            <button class="btn btn-primary save-agreement" id="nda-next" disabled>Submit  →</button>
          </div>
        </div>
          </div>
        </div>
      </div>
      @elseif($compliances && $compliances->nda_signed == 1)
      <div class="alert alert-success" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:20px;">✅</span>
        <div>
          <strong>Agreement Accepted</strong>
        </div>
      </div>
      @endif

      @if($compliances && $compliances->rule_book_signed == 0)
      {{-- ========== PAGE 3: RULE BOOK ========== --}}
      <div class="page active" id="page-3">
        <div class="card">
          <div class="card-header">
            <div class="icon">📖</div>
            <div>
              <h2>Official Rule Book & Code of Conduct</h2>
              <p>{{ getTenantName() }} — Company First | Process Driven | Growth Focused | People Respected</p>
            </div>
          </div>
          <div class="card-body">
            <div class="policy-scroll" id="rulebook-scroll" onscroll="checkScroll('rulebook')">
              <h3>1. PURPOSE</h3>
              <p>This Rule Book defines the standards of professional conduct, discipline, accountability, and operational behavior expected from every individual associated with {{ getTenantName() }}. The objective is to ensure ethical conduct, operational consistency, long-term company growth, and a respectful and professional work environment.</p>

              <h3>2. COMPANY-FIRST PRINCIPLE</h3>
              <p>All decisions, actions, and behaviors must prioritize the long-term interests, reputation, sustainability, and growth of {{ getTenantName() }}. Personal convenience, individual targets, or short-term gains must never override organizational interests. Employees are expected to evaluate decisions through the lens of company impact before execution.</p>

              <h3>3. PROCESS COMPLIANCE</h3>
              <p>{{ getTenantName() }} operates on structured processes and systems. Adherence to approved Standard Operating Procedures (SOPs) is mandatory across all functions. Any deviation must be: Justified, Documented, and Approved by authorized leadership.</p>

              <h3>4. PROFESSIONAL CONDUCT</h3>
              <p>Employees must maintain high standards including respectful communication, responsible behavior, and ethical decision-making. Harassment, discrimination, intimidation, or unprofessional behavior will not be tolerated.</p>

              <h3>5. SALES & CLIENT ENGAGEMENT STANDARDS</h3>
              <p>Sales and client-facing teams must ensure clear communication of scope, accurate representation of products/services, and alignment between customer expectations and delivery capability. <strong>Misrepresentation or overcommitment is considered a serious violation.</strong></p>

              <h3>6. OPERATIONS & DELIVERY STANDARDS</h3>
              <p>Operational teams must deliver services in line with committed scope, timelines, and quality benchmarks. All deliverables must follow documented workflows, meet quality standards, and be traceable through records. Operational shortcuts that compromise quality or trust are unacceptable.</p>

              <h3>7. TECHNOLOGY & DATA SECURITY</h3>
              <p>Technology teams must ensure platform stability, secure handling of data, and responsible system changes. Client data, company systems, and intellectual property must be protected at all times.</p>

              <h3>8. CUSTOMER SUPPORT RESPONSIBILITY</h3>
              <p>Customer support teams are the official voice of {{ getTenantName() }}. They must handle queries professionally, take ownership of issues until resolution, and escalate matters appropriately. Ignoring customer concerns or providing misleading information is unacceptable.</p>

              <h3>9. HUMAN RESOURCES & WORKPLACE STANDARDS</h3>
              <p>{{ getTenantName() }} is committed to maintaining fairness, transparency, and equal opportunity. All grievances, feedback, and disciplinary matters will be handled through defined HR processes. Internal politics, favoritism, or toxic behavior will be addressed strictly.</p>

              <h3>10. CROSS-FUNCTIONAL COLLABORATION</h3>
              <p>Employees are expected to collaborate across departments with a shared objective of company success. Inter-departmental conflicts must be resolved through discussion and escalation — not blame or confrontation.</p>

              <h3>11. TIME, DISCIPLINE & AVAILABILITY</h3>
              <p>Employees must respect working hours, meet deadlines, share Day-In & Day-Out reports timely, and remain accessible during assigned work hours. Failure to communicate delays may lead to salary deduction or termination.</p>

              <h3>12. ZERO-TOLERANCE VIOLATIONS</h3>
              <p>The following may result in immediate termination: Dishonesty or fraud, Client misguidance, Data or security breaches, Repeated process violations, Harassment or abusive conduct, Actions that damage company reputation.</p>

              <h3>13. DISCIPLINARY ACTION</h3>
              <p>Violations may lead to: Verbal or written warnings, Performance improvement plans, Suspension or reassignment, Termination of association. Decisions will be based on severity, impact, and recurrence.</p>

              <h3>14. DECISION-MAKING STANDARD</h3>
              <p>Before taking any decision, employees must assess: <em>"Is this decision aligned with the long-term interest of {{ getTenantName() }}?"</em> Decisions that conflict with this principle must not be pursued.</p>

              <h3>15. AMENDMENTS</h3>
              <p>{{ getTenantName() }} reserves the right to modify, update, or amend this Rule Book at any time. Revised versions will be communicated formally and shall supersede previous versions.</p>
            </div>
            <div class="scroll-prompt" id="rulebook-scroll-prompt">↓ Scroll to read the complete Rule Book before accepting</div>

            <div class="agree-box" id="rulebook-agree-box" style="opacity:0.5;pointer-events:none;">
              <input type="checkbox" id="rulebook-agree" onchange="updateAgreement()">
              <label for="rulebook-agree">I, <strong id="rulebook-name-display">{{ $employee->full_name }}</strong>, acknowledge that I have read and fully understood the {{ getTenantName() }} Employee Rule Book & Code of Conduct and agree to comply with all its terms.</label>
            </div>
            <div class="future-changes-notice">
              <span style="font-size:16px;">📧</span>
              <div>
                <strong>Future Amendments Notice:</strong> The Rule Book may be updated by {{ getTenantName() }} at any time as the organisation evolves. All revisions will be formally communicated to you via your <strong>registered email address</strong>. The revised version shall supersede all prior versions upon the communicated effective date.
              </div>
            </div>
        
        <div class="form-nav">
          {{-- <button class="btn btn-secondary" onclick="prevPage(4)">← Back</button> --}}
          <div class="right">
            <button class="btn btn-primary save-agreement" id="rulebook-next" disabled>Submit →</button>
          </div>
          </div>
        </div>
        </div>
      </div>
      @elseif($compliances && $compliances->rule_book_signed == 1)
      <div class="alert alert-success" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:20px;">✅</span>
        <div>   
          <strong>Rule Book Accepted</strong>
         </div>
      </div>
      @endif
      
      @if($compliances && $compliances->posh_completed == 0)
      {{-- ========== PAGE 4: POSH POLICY ========== --}}
      <div class="page active" id="page-4">
        <div class="card">
          <div class="card-header">
            <div class="icon">✈️</div>
            <div>
              <h2>{{ getTenantName() }} – POSH POLICY</h2>
                                <p>(Prevention of Sexual Harassment at Workplace)</p>
            </div>
          </div>
          <div class="card-body">
            <div class="policy-scroll" id="posh-scroll" onscroll="checkScroll('posh')">
              
                  <h3>1. PURPOSE</h3>
                  <p>{{ getTenantName() }} is committed to providing a safe, respectful, and professional
                      working environment free from sexual harassment. This policy is framed in
                      accordance with the Sexual Harassment of Women at Workplace (Prevention,
                      Prohibition and Redressal) Act, 2013.
                      Sexual harassment of any kind will not be tolerated</p>

                  <h3>2.Scope</h3>
                  <p>This policy applies to</p>
                  <ul>
                      <li> All employees (permanent, temporary, interns, consultants)</li>
                      <li>Clients, vendors, visitors</li>
                      <li>Office premises, field work, events, online communication</li>
                  </ul>

                  <h3>3. What Constitutes Sexual Harassment</h3>
                  <p>Sexual harassment includes but is not limited to:</p>
                  <ul>
                      <li>Unwelcome physical contact or advances</li>
                      <li>Requests for sexual favors</li>
                      <li>Sexually colored remarks or jokes</li>
                      <li>Showing pornography</li>
                      <li>Inappropriate messages, calls, or emails</li>
                      <li> Staring, gestures, or verbal abuse of sexual nature</li>
                      <li>Any behavior creating hostile work environment</li>
                  </ul>

                  <h3>4. Zero Tolerance Policy</h3>
                  <p>{{ getTenantName() }} follows strict zero tolerance for:</p>
                  <ul>
                      <li>Sexual harassment</li>
                      <li>Abusive behavior</li>
                      <li>Intimidation or retaliation</li>
                  </ul>
                  <p>Any proven misconduct may result in immediate termination.</p>


                  <h3>5.Internal Complaints Committee (ICC)</h3>
                  <p>
                      To address POSH complaints, {{ getTenantName() }} constitutes an Internal Complaints
                      Committee consisting of:
                  </p>
                  <ul>
                      <li>Presiding Officer (Senior woman employee)</li>
                      <li>HR Representative</li>
                      <li>Management Representative</li>
                      <li>External Member (as required by law)</li>
                  </ul>

                  <h3>6. Complaint Procedure</h3>
                  <ul>
                      <li>Complaint must be submitted in writing (email or letter) to HR or ICC</li>
                      <li>Complaint should ideally be filed within 3 months of incident</li>
                      <li>ICC will initiate investigation within 7 days</li>
                      <li>Both parties will be heard fairly</li>
                      <li>Final action taken within 90 days</li>
                      <p>Confidentiality will be strictly maintained</p>
                  </ul>

                  <h3>7. Protection Against Retaliation</h3>
                  <p>No employee will face:</p>
                  <ul>
                      <li> Demotion </li>
                      <li>Termination</li>
                      <li>Harassment</li>
                      <li> Threats for raising a genuine complaint.</li>
                      <p>Any retaliation will lead to disciplinary action</p>
                  </ul>

                  <h3>8. False Complaints</h3>
                  <p>While genuine complaints are encouraged, knowingly false complaints may result
                      in disciplinary action</p>

                  <h3>9.Disciplinary Actions</h3>
                  <p>Depending on severity:</p>
                  <ul>
                      <li> Written warning • Suspension • Termination • Legal action (if applicable)</li>
                  </ul>

                  <h3>10.Responsibilities of Employees</h3>
                  <p>Every employee must:</p>
                  <ul>
                      <li> Maintain respectful behavior</li>
                      <li>Report inappropriate conduct</li>
                      <li>Cooperate in investigations</li>
                      <li> Follow company conduct rules</li>
                  </ul>

                  <h3>11. Awareness & Training</h3>
                  <p>{{ getTenantName() }} will conduct periodic awareness programs to ensure employees
                      understand POSH guidelines</p>

                  <h3>12. Confidentiality</h3>
                  <p>All POSH complaints and proceedings will be kept strictly confidential </p>

            </div>
            <div class="scroll-prompt" id="posh-scroll-prompt">↓ Scroll to read the complete policy before accepting</div>

            <div class="agree-box" id="posh-agree-box" style="opacity:0.5;pointer-events:none;">
              <input type="checkbox" id="posh-agree" onchange="updateAgreement()">
              <label for="posh-agree">I, <strong id="posh-name-display">{{ $employee->full_name }}</strong>, acknowledge that I have read and fully understood the {{ getTenantName() }} POSH Policy and agree to comply with its terms.</label>
            </div>
            <div class="future-changes-notice">
              <span style="font-size:16px;">📧</span>
              <div>
                <strong>Acknowledgement:</strong> I have read and understood the POSH Policy of {{ getTenantName() }} and agree to comply
                      with it
              </div>
            </div>
      
          <div class="form-nav">
            {{-- <button class="btn btn-secondary" onclick="prevPage(5)">← Back</button> --}}
            <div class="right">
              <button class="btn btn-primary save-agreement" id="posh-next" disabled>Submit →</button>
            </div>
          </div>
          </div>
        </div>
      </div>
      @elseif($compliances && $compliances->posh_completed == 1)  
      <div class="alert alert-success" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:20px;">✅</span>
        <div>
          <strong>POSH Policy Accepted</strong>
         </div>
      </div>
      @endif

      @if($compliances && $compliances->travel_policy_signed == 0)
      {{-- ========== PAGE 5: TRAVEL POLICY ========== --}}
      <div class="page active" id="page-5">
        <div class="card">
          <div class="card-header">
            <div class="icon">✈️</div>
            <div>
              <h2>Travel Allowance Policy</h2>
              <p>Guidelines for official travel reimbursement</p>
            </div>
          </div>
          <div class="card-body">
            <div class="policy-scroll" id="travel-scroll" onscroll="checkScroll('travel')">
              <h3>PURPOSE</h3>
              <p>This policy defines guidelines for reimbursement of travel-related expenses incurred while performing official duties for {{ getTenantName() }}. The policy ensures fairness, transparency, and cost control while supporting business operations.</p>

              <h3>APPLICABILITY</h3>
              <p>Applicable to Sales Team (Field Executives, ASMs), Operations & Support Team (if required to travel), and Management & Leadership Team. Applies only to official business travel approved by the reporting manager.</p>

              <h3>TRAVEL ELIGIBILITY</h3>
              <p>Travel allowance is applicable when travel is undertaken for sales visits, client meetings, onboarding, collections, or official assignments — within or outside the assigned territory, as approved. <strong>Daily commuting from home to office is not covered.</strong></p>

              <h3>MODE OF TRAVEL & REIMBURSEMENT LIMITS</h3>
              <p><strong>Local Travel (Within City Limits):</strong></p>
              <ul>
                <li>Two-Wheeler (Sales/Field Staff): Actuals or ₹4 per km</li>
                <li>Four-Wheeler Personal (ASM/Approved roles): ₹6 per km</li>
                <li>Auto/Taxi (when personal vehicle not used): Actuals with receipt</li>
                <li>Public Transport (All employees): Actual ticket cost</li>
              </ul>
              <p><strong>Outstation Travel:</strong> Must be pre-approved. Eligible: Bus/Train (Sleeper/AC as approved), Economy class airfare (Management only, with approval), Local conveyance at destination.</p>

              <h3>DAILY ALLOWANCE (DA)</h3>
              <ul>
                <li>Sales / Field Staff: ₹1,000 per day</li>
                <li>ASM: ₹1,200 per day</li>
                <li>Management: ₹1,500 per day</li>
              </ul>
              <p>DA covers meals and incidental expenses unless otherwise specified.</p>

              <h3>STAY / ACCOMMODATION</h3>
              <p>Hotel stay is reimbursable only for approved outstation travel. Budget accommodation is preferred. Hotel invoice is mandatory for reimbursement.</p>

              <h3>EXPENSE CLAIM PROCESS</h3>
              <p>Travel expense claims must be submitted within <strong>7 working days</strong> of travel completion. Claims must include: Approved travel plan, Bills/receipts, and Purpose of travel. All claims must be approved by the Reporting Manager.</p>

              <h3>NON-REIMBURSABLE EXPENSES</h3>
              <ul>
                <li>Personal travel or detours</li>
                <li>Alcohol, tobacco, or personal entertainment</li>
                <li>Fines, penalties, or traffic challans</li>
                <li>Travel without prior approval (except emergencies)</li>
              </ul>

              <h3>MISUSE & DISCIPLINARY ACTION</h3>
              <p>Any false claims or misuse will result in rejection of claim, disciplinary action, and possible recovery of paid amount.</p>

              <h3>POLICY REVIEW</h3>
              <p>{{ getTenantName() }} reserves the right to modify or withdraw this policy at any time. Final interpretation lies with Management.</p>
            </div>
            <div class="scroll-prompt" id="travel-scroll-prompt">↓ Scroll to read the complete policy before accepting</div>

            <div class="agree-box" id="travel-agree-box" style="opacity:0.5;pointer-events:none;">
              <input type="checkbox" id="travel-agree" onchange="updateAgreement()">
              <label for="travel-agree">I, <strong id="travel-name-display">{{ $employee->full_name }}</strong>, acknowledge that I have read and fully understood the {{ getTenantName() }} Travel Allowance Policy and agree to comply with its terms.</label>
            </div>
            <div class="future-changes-notice">
              <span style="font-size:16px;">📧</span>
              <div>
                <strong>Future Amendments Notice:</strong> Travel allowance rates, eligibility criteria, and reimbursement limits are subject to periodic review and revision by Management. Any changes will be notified to you via your <strong>registered email address</strong> before coming into effect.
              </div>
            </div>
      
        <div class="form-nav">
          {{-- <button class="btn btn-secondary" onclick="prevPage(5)">← Back</button> --}}
          <div class="right">
            <button class="btn btn-primary save-agreement" id="travel-next" disabled>Submit →</button>
          </div>
        </div>
          </div>
        </div>
      </div>
      @elseif($compliances && $compliances->travel_policy_signed == 1)
      <div class="alert alert-success" style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:20px;">✅</span> 
        <div>
          <strong>Travel Policy Accepted</strong>
        </div>
      </div>
      @endif
    </div>
  </div>





{{-- All Documents Status --}}
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">📁 All Documents Status</span>
    <button type="button" id="all-documents-toggle" class="btn btn-secondary btn-sm" onclick="toggleAllDocument()" aria-expanded="true">
        Hide Details
      </button>
  </div>
  <div class="card-body" id="all-documents-section" style="display:block;">
    <div style="display:grid;gap:10px; width: 100%;">
      @foreach($documentLabels as $type => $label)
      @php
        $allowsMultiple = \App\Models\Document::allowsMultipleFiles($type);
        $docs = $allDocs->where('type', $type);
        $doc = $docs->first();
        $isRejected = $docs->contains(function($d) { return $d->status === 'rejected' && !$d->resubmitted_at; });
        $isVerified = $docs->contains(function($d) { return $d->status === 'verified'; });
        $isUploaded = $docs->contains(function($d) { return $d->status === 'uploaded'; });
        $fileCount = $docs->count();
      @endphp

      <div class="profiledoc" style="width: 100%;display:flex;justify-content:space-between;align-items:center;padding:12px;background:{{ $isRejected ? 'var(--redl)' : ($isVerified ? 'var(--greenl)' : 'var(--g1)') }};border-radius:6px;">
        <div style="display:flex;align-items:center;gap:10px;flex:1; ">
          <span style="font-weight:600;">📄 {{ $label }}</span>
          @if($allowsMultiple)
            <span class="badge badge-blue" style="font-size:11px;">📎 Multiple Files Allowed</span>
            @if($fileCount > 0)
              <small style="color:var(--muted);">({{ $fileCount }} file(s) uploaded)</small>
            @endif
          @else
            <span class="badge badge-gray" style="font-size:11px;">📄 Single File Only</span>
            @if($doc && $doc->original_name)
            <small style="color:var(--muted);">{{ $doc->original_name }}</small>
            @endif
          @endif
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
          @if($isVerified)
            <span class="badge badge-green">✅ Verified</span>
          @elseif($isRejected)
            @php
              $rejectedDoc = $docs->firstWhere(function($d) { return $d->status === 'rejected' && !$d->resubmitted_at; });
            @endphp
            <button type="button"
            class="btn btn-outline btn-sm upload-reject-toggle"
            data-doc-id="{{ $rejectedDoc->id }}"
            data-doc-type="{{ $type }}"
            data-doc-name="{{ $label }}"
            data-file="{{ $rejectedDoc->original_name ?? '' }}"
            data-rejected-by="{{ $rejectedDoc->rejectedBy?->name ?? 'Admin' }}"
            data-rejected-at="{{ $rejectedDoc->rejected_at?->format('d M Y, h:i A') }}"
            data-rejection-reason="{{ $rejectedDoc->rejection_reason ?? '' }}"
            data-allows-multiple="{{ $allowsMultiple ? '1' : '0' }}"
            style="
                background: #fff3cd;
                color: #856404;
                border: 1px solid #ffeeba;
                padding: 5px 10px;
                border-radius: 20px;
                font-size: 12px;
                cursor: pointer;
            ">❌ Rejected - Click here for Resubmit</button>

          @elseif($isUploaded)
            <span class="badge badge-orange">⏳ Pending Review</span>
          @else
            <button type="button"
            class="btn btn-outline btn-sm upload-toggle"
            data-type="{{ $type }}"
            data-name="{{ $label }}"
            data-file="{{ $doc->original_name ?? '' }}"
            data-allows-multiple="{{ $allowsMultiple ? '1' : '0' }}"
            style="
                background: #fff3cd;
                color: #856404;
                border: 1px solid #ffeeba;
                padding: 5px 10px;
                border-radius: 20px;
                font-size: 12px;
                cursor: pointer;
            ">
            📤 Click here to Upload
            </button>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>

{{-- Upload Document Modal --}}
<div id="uploadModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
  <div style="background:white; border-radius:8px; max-width:600px; width:90%; box-shadow:0 4px 20px rgba(0,0,0,0.15); overflow:hidden;">

    {{-- Modal Header --}}
    <div style="background:var(--redl); padding:15px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <span style="color:var(--red); font-size:18px; font-weight:700;">
        ⚠️ Upload Document
      </span>
      <button onclick="closeUploadModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:var(--muted); line-height:1;">&times;</button>
    </div>

    {{-- Modal Body --}}
    <div style="padding:20px;">
      <div style="background:var(--redl);border:1px solid #f5c0c0;border-radius:8px;padding:15px;">

        <div style="margin-bottom:15px;">
          <div style="font-weight:700;font-size:14px;">
            📄 <span id="docLabel"></span>
          </div>
          <small id="docFileName" style="color:var(--muted);"></small>
          <div id="docFileFormat" style="margin-top:8px;padding:8px;background:#e8f5e9;border-radius:4px;font-size:12px;color:#2e7d32;display:none;">
          </div>
        </div>

        <form method="POST" action="{{ route('staff.profile.submit') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="document_type" id="docType">

          <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:600;">Select File(s):</label>
            <input type="file" name="files[]" id="docFileInput" accept=".pdf,.jpg,.jpeg,.png" required
                   style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px; background:white;"
                   multiple>
          </div>

          <small id="docUploadInfo" style="color:var(--muted); display:block; margin-bottom:15px;">
            Accepted: PDF, JPG, PNG (Max 5MB per file)
          </small>

          <div style="display:flex; gap:10px; justify-content:flex-end;">
            <button type="button" onclick="closeUploadModal()"
                    style="padding:8px 16px; background:var(--muted); color:white; border:none; border-radius:6px; cursor:pointer;">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary" style="background:var(--green);">
              📤 Upload Document(s)
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

{{-- Rejection Details Modal --}}
<div id="rejectModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
  <div style="background:white; border-radius:8px; max-width:600px; width:90%; box-shadow:0 4px 20px rgba(0,0,0,0.15); overflow:hidden;">

    {{-- Modal Header --}}
    <div style="background:var(--redl); padding:15px 20px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
      <span style="color:var(--red); font-size:18px; font-weight:700;">
        📄 Resubmit Rejected Document
      </span>
      <button onclick="closeRejectModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:var(--muted); line-height:1;">&times;</button>
    </div>

    {{-- Modal Body --}}
    <div style="padding:20px;">
      <div style="background:var(--redl);border:1px solid #f5c0c0;border-radius:8px;padding:15px;">

        {{-- Document Info --}}
        <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:15px;flex-wrap:wrap;gap:10px;">
          <div>
            <div style="font-weight:700;font-size:16px;">📄 <span id="rejectDocName"></span></div>
            <div style="font-size:12px;color:var(--muted);margin-top:4px;">
              Rejected by: <span id="rejectRejectedBy"></span> |
              Date: <span id="rejectRejectedAt"></span>
            </div>
            <small id="rejectFileName" style="color:var(--muted);"></small>
            <div id="rejectFileFormat" style="margin-top:8px;padding:8px;background:#e8f5e9;border-radius:4px;font-size:12px;color:#2e7d32;display:none;">
            </div>
          </div>
          <span class="badge badge-red">Rejected </span>
        </div>

        {{-- Rejection Reason --}}
        <div id="rejectReasonBox" style="background:white;padding:12px;border-radius:6px;margin-bottom:15px;display:none;">
          <div style="font-size:11px;color:var(--muted);margin-bottom:4px;">Rejection Reason:</div>
          <div id="rejectReason" style="font-size:13px;color:var(--red);font-weight:600;"></div>
        </div>

        {{-- Resubmit Form --}}
        <form method="POST" action="{{ route('staff.profile.resubmit') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="document_id" id="rejectDocId">

          <div style="margin-bottom:15px;">
            <label style="display:block; margin-bottom:5px; font-weight:600;">Upload New File(s):</label>
            <input type="file" name="files[]" id="rejectFileInput" accept=".pdf,.jpg,.jpeg,.png" required
                   style="width:100%; padding:10px; border:1px solid var(--border); border-radius:6px; background:white;"
                   multiple>
          </div>

          <small id="rejectUploadInfo" style="color:var(--muted);display:block;margin-bottom:15px;">
            Accepted: PDF, JPG, PNG (Max 5MB per file)
          </small>

          <div style="display:flex; gap:10px; justify-content:flex-end;">
            <button type="button" onclick="closeRejectModal()"
                    style="padding:8px 16px; background:var(--muted); color:white; border:none; border-radius:6px; cursor:pointer;">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary" style="background:var(--green);">
              📤 Resubmit Document(s)
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

@endsection
@push('scripts')

<script>
// Document type configuration
const docConfig = {
    'aadhaar_document': { multiple: true, label: 'Aadhaar Card', format: 'PDF, JPG, PNG (Max 5MB per file)' },
    'pan_document': { multiple: false, label: 'PAN Card', format: 'PDF, JPG, PNG (Max 5MB)' },
    'passport_document': { multiple: false, label: 'Passport Photo', format: 'PDF, JPG, PNG (Max 5MB)' },
    'bank_passbook_document': { multiple: false, label: 'Bank Passbook/Cancelled Cheque', format: 'PDF, JPG, PNG (Max 5MB)' },
    'address_proof_document': { multiple: false, label: 'Address Proof', format: 'PDF, JPG, PNG (Max 5MB)' },
    'academic_certificates': { multiple: true, label: 'Academic Certificates', format: 'PDF, JPG, PNG (Max 5MB per file)' },
    'offer_letter': { multiple: true, label: 'Offer Letter', format: 'PDF, JPG, PNG (Max 5MB per file)' },
    'last_company_proof': { multiple: true, label: 'Experience/Relieving Letters/Offer Letters', format: 'PDF, JPG, PNG (Max 5MB per file)' },
    'last_company_salary_slips': { multiple: true, label: 'Salary Slips (Last 3 Months)', format: 'PDF, JPG, PNG (Max 5MB per file)' },
    'police_verification': { multiple: false, label: 'Police Verification', format: 'PDF, JPG, PNG (Max 5MB)' }
};

// Open upload modal
document.querySelectorAll('.upload-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
        let type = this.getAttribute('data-type');
        let name = this.getAttribute('data-name');
        let file = this.getAttribute('data-file');
        let allowsMultiple = this.getAttribute('data-allows-multiple') === '1';

        // Set values
        document.getElementById('docType').value = type;
        document.getElementById('docLabel').innerText = name;
        document.getElementById('docFileName').innerText = file ? 'Current file: ' + file : '';

        // Show file format info
        const config = docConfig[type] || { multiple: allowsMultiple, format: 'PDF, JPG, PNG (Max 5MB per file)' };
        const formatInfo = document.getElementById('docFileFormat');
        formatInfo.style.display = 'block';
        formatInfo.innerHTML = '<strong>Format:</strong> ' + config.format + 
                              '<br><strong>Files:</strong> ' + (config.multiple ? 'Multiple files allowed' : 'Single file only');

        // Update file input based on config
        const fileInput = document.getElementById('docFileInput');
        if (config.multiple) {
            fileInput.setAttribute('multiple', 'multiple');
            document.getElementById('docUploadInfo').innerText = 'Accepted: ' + config.format;
        } else {
            fileInput.removeAttribute('multiple');
            document.getElementById('docUploadInfo').innerText = 'Accepted: ' + config.format;
        }

        // Show modal
        document.getElementById('uploadModal').style.display = 'flex';
    });
});

// Open reject modal
document.querySelectorAll('.upload-reject-toggle').forEach(btn => {
    btn.addEventListener('click', function () {
        let docId = this.getAttribute('data-doc-id');
        let docType = this.getAttribute('data-doc-type');
        let docName = this.getAttribute('data-doc-name');
        let file = this.getAttribute('data-file');
        let rejectedBy = this.getAttribute('data-rejected-by');
        let rejectedAt = this.getAttribute('data-rejected-at');
        let rejectionReason = this.getAttribute('data-rejection-reason');
        let allowsMultiple = this.getAttribute('data-allows-multiple') === '1';

        // Set values
        document.getElementById('rejectDocId').value = docId;
        document.getElementById('rejectDocName').innerText = docName;
        document.getElementById('rejectRejectedBy').innerText = rejectedBy;
        document.getElementById('rejectRejectedAt').innerText = rejectedAt;

        // Show file name if exists
        if (file) {
            document.getElementById('rejectFileName').innerText = 'Previous file: ' + file;
        }

        // Show file format info
        const config = docConfig[docType] || { multiple: allowsMultiple, format: 'PDF, JPG, PNG (Max 5MB per file)' };
        const formatInfo = document.getElementById('rejectFileFormat');
        formatInfo.style.display = 'block';
        formatInfo.innerHTML = '<strong>Format:</strong> ' + config.format + 
                              '<br><strong>Files:</strong> ' + (config.multiple ? 'Multiple files allowed' : 'Single file only');

        // Update file input based on config
        const fileInput = document.getElementById('rejectFileInput');
        if (config.multiple) {
            fileInput.setAttribute('multiple', 'multiple');
            document.getElementById('rejectUploadInfo').innerText = 'Accepted: ' + config.format;
        } else {
            fileInput.removeAttribute('multiple');
            document.getElementById('rejectUploadInfo').innerText = 'Accepted: ' + config.format;
        }

        // Show rejection reason if exists
        if (rejectionReason) {
            document.getElementById('rejectReason').innerText = rejectionReason;
            document.getElementById('rejectReasonBox').style.display = 'block';
        } else {
            document.getElementById('rejectReasonBox').style.display = 'none';
        }

        // Show modal
        document.getElementById('rejectModal').style.display = 'flex';
    });
});

// Close upload modal
function closeUploadModal() {
    document.getElementById('uploadModal').style.display = 'none';
    // Reset form
    document.querySelector('#uploadModal input[type="file"]').value = '';
}

// Close reject modal
function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    // Reset form
    document.querySelector('#rejectModal input[type="file"]').value = '';
}

// Close modals when clicking outside
document.getElementById('uploadModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeUploadModal();
    }
});

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});

// Close modals on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUploadModal();
        closeRejectModal();
    }
});
</script>
















<style>
  :root {
    --yellow: #F5C400;
    --yellow-light: #FFF3B0;
    --yellow-dark: #C49A00;
    --black: #0D0D0D;
    --dark: #1A1A1A;
    --mid: #2C2C2C;
    --gray: #888;
    --light-gray: #F0F0F0;
    --white: #FFFFFF;
    --green: #2D9E6B;
    --red: #D94040;
    --border: #E0E0E0;
    --radius: 12px;
    --shadow: 0 4px 24px rgba(0,0,0,0.08);
  }
  

  /* SECTION CARD */
  .card {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 20px;
    overflow: hidden;
  }
  .card-header {
    background: var(--black);
    color: var(--white);
    padding: 18px 28px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .card-header .icon {
    width: 32px; height: 32px;
    background: var(--yellow);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }
  .card-header h2 { font-size: 15px; font-weight: 600; }
  .card-header p { font-size: 12px; opacity: 0.6; margin-top: 2px; }
  .card-body { padding: 28px; }

  /* FORM FIELDS */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .form-grid.three { grid-template-columns: 1fr 1fr 1fr; }
  .form-grid.full { grid-template-columns: 1fr; }
  .field { display: flex; flex-direction: column; gap: 6px; }
  .field.span2 { grid-column: span 2; }
  .field.span3 { grid-column: span 3; }
  label {
    font-size: 12px;
    font-weight: 600;
    color: var(--mid);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  label .req { color: var(--red); margin-left: 2px; }
  input[type="text"], input[type="date"], input[type="email"],
  input[type="tel"], input[type="number"], select, textarea {
    border: 1.5px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    font-family: inherit;
    font-size: 14px;
    color: var(--dark);
    background: #FAFAFA;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
    width: 100%;
  }
  input:focus, select:focus, textarea:focus {
    border-color: var(--yellow-dark);
    background: var(--white);
    box-shadow: 0 0 0 3px rgba(245,196,0,0.15);
  }
  input.error, select.error, textarea.error { border-color: var(--red); }
  textarea { resize: vertical; min-height: 80px; }
  select { cursor: pointer; }

  /* SECTION DIVIDER */
  .section-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--yellow-dark);
    margin: 24px 0 14px;
    padding-bottom: 8px;
    border-bottom: 2px solid var(--yellow-light);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  /* TABLE FOR EDUCATION */
  .mini-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .mini-table th {
    background: var(--black);
    color: var(--yellow);
    padding: 9px 12px;
    text-align: left;
    font-size: 11px;
    letter-spacing: 0.5px;
    font-weight: 600;
  }
  .mini-table td { padding: 6px 6px; border-bottom: 1px solid var(--border); }
  .mini-table tr:last-child td { border-bottom: none; }
  .mini-table input { border-radius: 6px; padding: 7px 10px; font-size: 13px; }

  /* DOCUMENT UPLOAD */
  .upload-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .upload-item {
    border: 1.5px dashed var(--border);
    border-radius: 10px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
    background: #FAFAFA;
  }
  .upload-item:hover { border-color: var(--yellow-dark); background: var(--yellow-light); }
  .upload-item.uploaded { border-color: var(--green); border-style: solid; background: #f0fdf7; }
  .upload-item input[type="file"] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
  }
  .upload-icon {
    width: 36px; height: 36px;
    background: var(--light-gray);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    transition: background 0.2s;
  }
  .upload-item.uploaded .upload-icon { background: #d1fae5; }
  .upload-label { font-size: 12.5px; font-weight: 600; color: var(--mid); line-height: 1.3; }
  .upload-status { font-size: 11px; color: var(--gray); margin-top: 2px; }
  .upload-item.uploaded .upload-status { color: var(--green); font-weight: 600; }
  .upload-req { font-size: 10px; color: var(--red); margin-top: 2px; display: none; }
  .upload-req.show { display: block; }

  /* POLICY VIEWER */
  .policy-scroll {
    border: 1.5px solid var(--border);
    border-radius: 10px;
    height: 280px;
    overflow-y: scroll;
    padding: 20px 24px;
    font-size: 13px;
    line-height: 1.7;
    color: #333;
    background: #FAFAFA;
    scroll-behavior: smooth;
  }
  .policy-scroll h3 { font-size: 14px; font-weight: 700; margin: 16px 0 8px; color: var(--black); }
  .policy-scroll h3:first-child { margin-top: 0; }
  .policy-scroll p { margin-bottom: 10px; }
  .policy-scroll ul { padding-left: 20px; margin-bottom: 10px; }
  .policy-scroll li { margin-bottom: 5px; }
  .scroll-prompt {
    text-align: center;
    font-size: 12px;
    color: var(--gray);
    padding: 8px;
    margin-top: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
  }
  .scroll-prompt.done { color: var(--green); }

  /* CHECKBOX AGREE */
  .agree-box {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    background: var(--yellow-light);
    border: 1.5px solid var(--yellow);
    border-radius: 10px;
    margin-top: 14px;
    cursor: pointer;
  }
  .agree-box input[type="checkbox"] { width: 18px; height: 18px; accent-color: var(--yellow-dark); flex-shrink: 0; margin-top: 2px; cursor: pointer; }
  .agree-box label { font-size: 13px; font-weight: 500; color: var(--dark); cursor: pointer; line-height: 1.5; }

  /* SIGNATURE */
  .sig-container {
    border: 2px solid var(--border);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    background: #fff;
  }
  .sig-tools {
    background: var(--light-gray);
    padding: 8px 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 1px solid var(--border);
    flex-wrap: wrap;
  }
  .sig-tool-label { font-size: 11px; font-weight: 700; color: var(--gray); text-transform: uppercase; letter-spacing: 0.5px; }
  .pen-size {
    display: flex;
    gap: 6px;
    align-items: center;
  }
  .pen-btn {
    width: 28px; height: 28px;
    border-radius: 6px;
    border: 1.5px solid var(--border);
    background: white;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px;
    font-weight: 700;
    transition: all 0.15s;
    font-family: inherit;
    color: var(--mid);
  }
  .pen-btn.active { border-color: var(--yellow-dark); background: var(--yellow); color: var(--black); }
  .color-picker { display: flex; gap: 5px; }
  .color-dot {
    width: 22px; height: 22px;
    border-radius: 50%;
    cursor: pointer;
    border: 2.5px solid transparent;
    transition: transform 0.15s;
  }
  .color-dot.active { border-color: var(--yellow-dark); transform: scale(1.2); }
  canvas#sigCanvas {
    display: block;
    cursor: crosshair;
    width: 100%;
    touch-action: none;
  }
  .sig-hint {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #CCC;
    font-size: 15px;
    font-style: italic;
    pointer-events: none;
    text-align: center;
    transition: opacity 0.3s;
  }
  .sig-hint.hidden { opacity: 0; }
  .sig-actions { display: flex; gap: 8px; margin-top: 10px; }

  /* BUTTONS */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
  }
  .btn-primary {
    background: var(--yellow);
    color: var(--black);
  }
  .btn-primary:hover { background: var(--yellow-dark); color: white; }
  .btn-secondary {
    background: transparent;
    color: var(--mid);
    border: 1.5px solid var(--border);
  }
  .btn-secondary:hover { background: var(--light-gray); }
  .btn-danger { background: #fff0f0; color: var(--red); border: 1.5px solid #ffd0d0; }
  .btn-danger:hover { background: var(--red); color: white; }
  .btn-sm { padding: 7px 14px; font-size: 12px; }
  .btn-success { background: var(--green); color: white; }
  .btn-success:hover { background: #1e7a52; }

  /* NAV BUTTONS */
  .form-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
        justify-content: end;
  }
  .form-nav .right { display: flex; gap: 10px; }

  /* PAGES */
  .page { display: none; }
  .page.active { display: block; animation: fadeIn 0.3s ease; }
  @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

  /* LEGAL NOTICE */
  .legal-notice {
    background: var(--black);
    color: rgba(255,255,255,0.7);
    border-radius: 10px;
    padding: 16px 20px;
    font-size: 12px;
    line-height: 1.6;
    display: flex;
    gap: 12px;
    align-items: flex-start;
    margin-bottom: 20px;
  }
  .legal-notice .icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
  .legal-notice strong { color: var(--yellow); }

  /* SUCCESS */
  .success-page {
    text-align: center;
    padding: 60px 32px;
  }
  .success-icon {
    width: 80px; height: 80px;
    background: var(--green);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 36px;
    margin: 0 auto 24px;
    animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  @keyframes popIn { from { transform: scale(0); } to { transform: scale(1); } }
  .success-page h2 { font-size: 28px; font-weight: 700; margin-bottom: 10px; }
  .success-page p { color: var(--gray); font-size: 15px; max-width: 440px; margin: 0 auto 28px; line-height: 1.6; }
  .ref-box {
    background: var(--black);
    color: var(--yellow);
    border-radius: 10px;
    padding: 16px 28px;
    display: inline-block;
    font-family: 'DM Mono', monospace;
    font-size: 14px;
    letter-spacing: 2px;
    margin-bottom: 28px;
  }
  .ref-box span { color: rgba(255,255,255,0.5); font-size: 11px; display: block; letter-spacing: 0.5px; margin-bottom: 4px; font-family: 'DM Sans', sans-serif; }

  /* META INFO */
  .meta-row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 11.5px;
    color: var(--gray);
    align-items: center;
    justify-content: center;
    margin-top: 16px;
  }
  .meta-dot { width: 4px; height: 4px; background: var(--border); border-radius: 50%; }

  /* VALIDATION */
  .field-error { font-size: 11px; color: var(--red); margin-top: 3px; display: none; }
  .field-error.show { display: block; }

  /* RESPONSIVE */
  @media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-grid.three { grid-template-columns: 1fr; }
    .field.span2, .field.span3 { grid-column: span 1; }
    .upload-grid { grid-template-columns: 1fr; }
    .top-nav { padding: 10px 14px; gap: 10px; }
    .card-body { padding: 16px; }
    .main { padding: 0 10px 60px; margin-top: 20px; }
    .card-header { padding: 14px 16px; }
    .card-header h2 { font-size: 14px; }
    .progress-steps { gap: 0; }
    .step-tab { padding: 10px 8px; font-size: 10.5px; gap: 5px; }
    .step-num { width: 18px; height: 18px; font-size: 10px; }
    .form-nav { flex-direction: column; gap: 10px; }
    .form-nav .right { width: 100%; }
    .form-nav .btn { width: 100%; justify-content: center; }
    .btn { padding: 11px 18px; font-size: 13px; }
    .legal-notice { padding: 12px 14px; font-size: 12px; }
    .sig-tools { flex-wrap: wrap; gap: 6px; }
    #summary-box { grid-template-columns: 1fr; }
    .otp-box { padding: 14px; }
    .section-label { font-size: 10px; flex-wrap: wrap; gap: 6px; }
    .section-label label { font-size: 11px; }
    .mini-table th, .mini-table td { padding: 6px 8px; font-size: 11px; }
    .print-header { flex-direction: column; gap: 10px; }
    .print-title-block { text-align: left; }
  }
  @media (max-width: 400px) {
    .step-tab span, .step-tab { font-size: 9px; padding: 8px 4px; }
  }

  /* TIMESTAMP BADGE */
  .ts-badge {
    font-family: 'DM Mono', monospace;
    font-size: 11px;
    background: var(--light-gray);
    padding: 4px 10px;
    border-radius: 6px;
    color: var(--gray);
    display: inline-block;
    margin-top: 8px;
  }

  /* TOOLTIP */
  .tooltip { position: relative; display: inline-block; }
  .tooltip-text {
    visibility: hidden;
    background: var(--black);
    color: var(--white);
    text-align: center;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 11px;
    position: absolute;
    z-index: 10;
    bottom: 130%;
    left: 50%;
    transform: translateX(-50%);
    white-space: nowrap;
  }
  .tooltip:hover .tooltip-text { visibility: visible; }

  .highlight-yellow { color: var(--yellow-dark); font-weight: 600; }

  /* FUTURE CHANGES NOTICE */
  .future-changes-notice {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    background: #F0F4FF;
    border: 1.5px solid #BFD0FF;
    border-left: 4px solid #3B5BDB;
    border-radius: 10px;
    padding: 14px 16px;
    margin-top: 12px;
    font-size: 12.5px;
    color: #1D2C6B;
    line-height: 1.6;
  }
  .future-changes-notice strong { color: #1D2C6B; }

  /* OTP BOX */
  .otp-box {
    border: 1.5px solid var(--border);
    border-radius: 12px;
    padding: 20px;
    background: #FAFAFA;
  }
  .otp-top { display: flex; gap: 14px; align-items: flex-start; }

  /* PRINT DOCUMENT STYLES */
  .print-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding-bottom: 16px;
    border-bottom: 3px solid #0D0D0D;
    margin-bottom: 20px;
  }
  .print-logo-block { display: flex; gap: 12px; align-items: center; }
  .print-logo-co { height: 44px; }
  .print-co-name { font-size: 18px; font-weight: 800; color: #0D0D0D; }
  .print-co-addr { font-size: 11px; color: #666; margin-top: 2px; }
  .print-title-block { text-align: right; }
  .print-doc-title { font-size: 16px; font-weight: 800; color: #0D0D0D; letter-spacing: 0.5px; }
  .print-ref { font-size: 12px; color: #F5C400; background: #0D0D0D; padding: 2px 10px; border-radius: 4px; display: inline-block; margin-top: 4px; font-family: monospace; }
  .print-ts { font-size: 11px; color: #888; margin-top: 4px; }
  .print-footer { margin-top: 32px; padding-top: 12px; border-top: 1px solid #ddd; font-size: 10px; color: #888; text-align: center; }
  .print-section { margin-bottom: 20px; }
  .print-section-title { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; color: #C49A00; border-bottom: 2px solid #FFF3B0; padding-bottom: 6px; margin-bottom: 12px; }
  .print-row { display: flex; gap: 24px; margin-bottom: 8px; flex-wrap: wrap; }
  .print-field { flex: 1; min-width: 140px; }
  .print-field-label { font-size: 9px; text-transform: uppercase; letter-spacing: 0.6px; color: #888; font-weight: 700; margin-bottom: 2px; }
  .print-field-value { font-size: 13px; font-weight: 500; color: #1A1A1A; border-bottom: 1px solid #E0E0E0; padding-bottom: 3px; min-height: 20px; }
  .print-sig-box { border: 1.5px solid #ddd; border-radius: 8px; padding: 10px; display: inline-block; }
  .print-meta-row { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 12px; padding: 10px 14px; background: #f8f8f8; border-radius: 8px; font-size: 11px; }
  .print-meta-item { display: flex; flex-direction: column; gap: 2px; }
  .print-meta-label { font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; color: #888; font-weight: 700; }
  .print-meta-value { font-size: 11px; color: #333; font-family: monospace; }

  @media print {
    body * { visibility: hidden; }
    #print-document, #print-document * { visibility: visible; }
    #print-document { display: block !important; position: fixed; top: 0; left: 0; width: 100%; padding: 24px; font-family: 'DM Sans', Arial, sans-serif; background: white; z-index: 9999; }
    .top-nav, .progress-wrapper { display: none !important; }
  }

  /* SECTION ACKNOWLEDGEMENTS */
  .section-ack {
    display: flex;
    gap: 14px;
    background: #FFFBEB;
    border: 1.5px solid #F5C400;
    border-left: 4px solid #C49A00;
    border-radius: 10px;
    padding: 16px 18px;
    margin-top: 20px;
    margin-bottom: 4px;
    align-items: flex-start;
  }
  .section-ack-icon {
    font-size: 20px;
    flex-shrink: 0;
    margin-top: 2px;
  }
  .section-ack-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--black);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 6px;
  }
  .section-ack-text {
    font-size: 12.5px;
    color: #5A4A00;
    line-height: 1.6;
    margin-bottom: 10px;
  }
  .section-ack-check {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--dark);
    cursor: pointer;
  }
  .section-ack-check input {
    accent-color: var(--yellow-dark);
    width: 16px;
    height: 16px;
    cursor: pointer;
    flex-shrink: 0;
  }
</style>


<script>
let currentPage = 1;
const totalPages = 6;
let sigCanvas, ctx, isDrawing = false;
let penColor = '#0D0D0D', penSize = 2.5;
let sigHasSig = false;
let scrolled = { tnc: false, nda: false, rulebook: false, travel: false };
let personalInfoVisible = true;
let policyAgreementsVisible = true;

function togglePersonalInfo() {
  const body = document.getElementById('personal-info-body');
  const btn = document.getElementById('personal-info-toggle');
  if (!body || !btn) return;

  personalInfoVisible = !personalInfoVisible;
  body.style.display = personalInfoVisible ? '' : 'none';
  btn.textContent = personalInfoVisible ? 'Hide Details' : 'Show Details';
  btn.setAttribute('aria-expanded', personalInfoVisible ? 'true' : 'false');
}

function togglePolicyAgreements() {
  const body = document.getElementById('policy-agreements-body');
  const btn = document.getElementById('policy-agreements-toggle');
  if (!body || !btn) return;

  policyAgreementsVisible = !policyAgreementsVisible;
  body.style.display = policyAgreementsVisible ? '' : 'none';
  btn.textContent = policyAgreementsVisible ? 'Hide Details' : 'Show Details';
  btn.setAttribute('aria-expanded', policyAgreementsVisible ? 'true' : 'false');
}

function toggleAllDocument() {
  const body = document.getElementById('all-documents-section');
  const btn = document.getElementById('all-documents-toggle');
  if (!body || !btn) return;
  const isVisible = body.style.display !== 'none';
  body.style.display = isVisible ? 'none' : '';
  btn.textContent = isVisible ? 'Show All Documents' : 'Hide All Documents';
  btn.setAttribute('aria-expanded', !isVisible ? 'true' : 'false');

}

// INIT
window.onload = function() {
  updateTimestamp();
  setInterval(updateTimestamp, 1000);
  initCanvas();
  buildSummary();
  updateAgreement();
};

function updateTimestamp() {
  const now = new Date();
  const ts = now.toLocaleString('en-IN', { dateStyle: 'long', timeStyle: 'medium' });
  const el = document.getElementById('timestamp-display');
  if(el) el.textContent = '📅 ' + ts + ' IST';
  // fake IP for display
  const ipEl = document.getElementById('ip-display');
  if(ipEl && ipEl.textContent === '🌐 Recording IP...') ipEl.textContent = '🌐 IP: 103.xx.xx.xx (recorded)';
}

// CANVAS SIGNATURE
function initCanvas() {
  sigCanvas = document.getElementById('sigCanvas');
  if(!sigCanvas) return;
  sigCanvas.width = sigCanvas.offsetWidth || 800;
  ctx = sigCanvas.getContext('2d');
  ctx.fillStyle = '#FFFFFF';
  ctx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
  ctx.strokeStyle = penColor;
  ctx.lineWidth = penSize;
  ctx.lineCap = 'round';
  ctx.lineJoin = 'round';

  sigCanvas.addEventListener('mousedown', startDraw);
  sigCanvas.addEventListener('mousemove', draw);
  sigCanvas.addEventListener('mouseup', stopDraw);
  sigCanvas.addEventListener('mouseleave', stopDraw);
  sigCanvas.addEventListener('touchstart', e => { e.preventDefault(); startDraw(e.touches[0]); }, {passive:false});
  sigCanvas.addEventListener('touchmove', e => { e.preventDefault(); draw(e.touches[0]); }, {passive:false});
  sigCanvas.addEventListener('touchend', stopDraw);
  window.addEventListener('resize', () => {
    const data = sigCanvas.toDataURL();
    sigCanvas.width = sigCanvas.offsetWidth;
    ctx.fillStyle='#fff'; ctx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
    const img = new Image(); img.onload = ()=>ctx.drawImage(img,0,0); img.src=data;
  });
}

function getPos(e) {
  const r = sigCanvas.getBoundingClientRect();
  return { x: (e.clientX-r.left)*(sigCanvas.width/r.width), y: (e.clientY-r.top)*(sigCanvas.height/r.height) };
}
function startDraw(e) {
  isDrawing = true;
  const p = getPos(e);
  ctx.beginPath(); ctx.moveTo(p.x, p.y);
  document.getElementById('sig-hint').classList.add('hidden');
  sigHasSig = true;
}
function draw(e) {
  if(!isDrawing) return;
  ctx.strokeStyle = penColor; ctx.lineWidth = penSize;
  const p = getPos(e);
  ctx.lineTo(p.x, p.y); ctx.stroke();
  ctx.beginPath(); ctx.moveTo(p.x, p.y);
}
function stopDraw() { isDrawing = false; ctx.beginPath(); }
function clearSignature() {
  ctx.fillStyle='#fff'; ctx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
  sigHasSig = false;
  document.getElementById('sig-hint').classList.remove('hidden');
}
function setPenSize(s, btn) {
  penSize = s;
  document.querySelectorAll('.pen-btn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
}
function setPenColor(c, dot) {
  penColor = c;
  document.querySelectorAll('.color-dot').forEach(d=>d.classList.remove('active'));
  dot.classList.add('active');
}

// SCROLL DETECTION
function checkScroll(policy) {
  const el = document.getElementById(policy+'-scroll');
  const prompt = document.getElementById(policy+'-scroll-prompt');
  const agreeBox = document.getElementById(policy+'-agree-box');
  const pct = el.scrollTop / (el.scrollHeight - el.clientHeight);
  if(pct > 0.85) {
    scrolled[policy] = true;
    prompt.textContent = '✓ You have read the complete document';
    prompt.classList.add('done');
    agreeBox.style.opacity = '1';
    agreeBox.style.pointerEvents = 'auto';
  }
}

// AGREEMENT TRACKING
function updateAgreement() {
  const syncAgreementButton = (agreeId, nextId) => {
    const agreeEl = document.getElementById(agreeId);
    const nextEl = document.getElementById(nextId);
    if (!nextEl) return;
    nextEl.disabled = !(agreeEl && agreeEl.checked);
  };

  syncAgreementButton('tnc-agree', 'tnc-next');
  syncAgreementButton('nda-agree', 'nda-next');
  syncAgreementButton('rulebook-agree', 'rulebook-next');
  syncAgreementButton('travel-agree', 'travel-next');
  syncAgreementButton('posh-agree', 'posh-next');
}

function agreementKeyFromCheckboxId(checkboxId) {
  return String(checkboxId || '').replace(/-agree$/, '');
}

function getAgreementCheckboxIdFromButton(buttonId) {
  return String(buttonId || '').replace(/-next$/, '-agree');
}

async function saveAgreementForButton(buttonEl) {
  const checkboxId = getAgreementCheckboxIdFromButton(buttonEl.id);
  const checkbox = document.getElementById(checkboxId);

  if (!checkbox || !checkbox.checked) {
    alert('Please check the agreement before submitting.');
    return;
  }

  const agreementKey = agreementKeyFromCheckboxId(checkboxId);
  const oldText = buttonEl.textContent;
  buttonEl.disabled = true;
  buttonEl.textContent = 'Saving...';

  try {
    const response = await fetch("{{ route('staff.profile.save-agreement') }}", {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': "{{ csrf_token() }}",
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        agreement: agreementKey,
        accepted: checkbox.checked
      })
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Unable to save agreement.');
    }
    
    window.location.reload();
  } catch (error) {
    buttonEl.disabled = false;
    buttonEl.textContent = oldText;
    alert(error.message || 'Unable to save agreement. Please try again.');
  }
}

document.querySelectorAll('.save-agreement').forEach(btn => {
  btn.addEventListener('click', function () {
    saveAgreementForButton(this);
  });
});

function toggleSubmit() {
  const agreed = document.getElementById('final-agree').checked;
  const btn = document.getElementById('submit-btn');
  if(btn) btn.disabled = !(agreed && otpVerified && sigHasSig);
}

// PAGE NAVIGATION
function goToPage(n) {
  if(n > currentPage) return;
  showPage(n);
}

function nextPage(from) {
  if(from === 1) {
    if(!validateJoiningForm()) return;
    const name = document.getElementById('fullname').value || '[Employee Name]';
    ['tnc-name-display','nda-name-display','rulebook-name-display','travel-name-display','final-name','joining-decl-name'].forEach(id => {
      const el = document.getElementById(id); if(el) el.textContent = name;
    });
    document.getElementById('submit-name').textContent = name;
    document.getElementById('submit-pos').textContent = document.getElementById('position').value || '—';
  }
  if(from === 2) {
    const tncAgree = document.getElementById('tnc-agree');
    if(tncAgree && !tncAgree.checked) return;
  }
  if(from === 3) {
    const ndaAgree = document.getElementById('nda-agree');
    if(ndaAgree && !ndaAgree.checked) return;
  }
  if(from === 4) {
    const rulebookAgree = document.getElementById('rulebook-agree');
    if(rulebookAgree && !rulebookAgree.checked) return;
  }
  if(from === 5) {
    const travelAgree = document.getElementById('travel-agree');
    const poshAgree = document.getElementById('posh-agree');
    if((travelAgree && !travelAgree.checked) || (poshAgree && !poshAgree.checked)) return;
  }
  if(from === 6) buildSummary();
  showPage(from + 1);
}

function prevPage(from) { showPage(from - 1); }

// SAME AS CURRENT ADDRESS
function copyCurrentToPermanent(cb) {
  const fields = [['curraddr','permaddr'],['currcity','permcity'],['currstate','permstate'],['currzip','permzip'],['currcountry','permcountry']];
  const grid = document.getElementById('perm-address-grid');
  if(cb.checked) {
    fields.forEach(([src,dst]) => {
      const s = document.getElementById(src), d = document.getElementById(dst);
      if(s && d) { d.value = s.value; d.disabled = true; d.style.background='#F0F0F0'; d.style.color='#888'; }
    });
    if(grid) grid.style.opacity = '0.7';
  } else {
    fields.forEach(([,dst]) => {
      const d = document.getElementById(dst);
      if(d) { d.disabled = false; d.style.background=''; d.style.color=''; }
    });
    if(grid) grid.style.opacity = '1';
  }
}

// FRESHER TOGGLE
function toggleFresher(cb) {
  const block = document.getElementById('emp-history-block');
  const notice = document.getElementById('fresher-notice');
  const textFields = ['lastemployer','jobtitle','empaddr','responsibilities','reasonleaving'];
  if(cb.checked) {
    textFields.forEach(id => { const el = document.getElementById(id); if(el){el.value='N/A';el.disabled=true;el.style.background='#F0F0F0';el.style.color='#888';} });
    ['empstart','empend'].forEach(id => { const el = document.getElementById(id); if(el){el.value='';el.disabled=true;el.style.background='#F0F0F0';} });
    if(block) block.style.opacity = '0.5';
    if(notice) { notice.style.display = 'flex'; }
  } else {
    textFields.forEach(id => { const el = document.getElementById(id); if(el){el.value='';el.disabled=false;el.style.background='';el.style.color='';} });
    ['empstart','empend'].forEach(id => { const el = document.getElementById(id); if(el){el.disabled=false;el.style.background='';} });
    if(block) block.style.opacity = '1';
    if(notice) notice.style.display = 'none';
  }
}

// SECTION ACKNOWLEDGEMENT TRACKER
function trackSectionAck(cb) {
  const box = cb.closest('.section-ack');
  if(!box) return;
  if(cb.checked) {
    box.style.borderColor = '#2D9E6B'; box.style.borderLeftColor = '#2D9E6B'; box.style.background = '#f0fdf7';
    box.querySelector('.section-ack-title').style.color = '#1e7a52';
  } else {
    box.style.borderColor = '#F5C400'; box.style.borderLeftColor = '#C49A00'; box.style.background = '#FFFBEB';
    box.querySelector('.section-ack-title').style.color = 'var(--black)';
  }
}

// UPDATE JOINING DECLARATION NAME
function updateJoiningDeclName() {
  const name = document.getElementById('fullname')?.value || '[Employee Name]';
  const el = document.getElementById('joining-decl-name');
  if(el) el.textContent = name || '[Employee Name]';
}


function showPage(n) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const pg = document.getElementById('page-' + n);
  if(pg) pg.classList.add('active');
  document.querySelectorAll('.step-tab').forEach((t,i) => {
    t.classList.remove('active','done');
    if(i+1 < n) t.classList.add('done');
    if(i+1 === n) t.classList.add('active');
  });
  currentPage = n;
  window.scrollTo({top:0,behavior:'smooth'});
  if(n === 7) {
    setTimeout(()=>{ if(sigCanvas) sigCanvas.width = sigCanvas.offsetWidth || 700; initCanvas(); }, 100);
  }
}

// VALIDATION
function validateJoiningForm() {
  const required = ['fullname','dob','gender','curraddr','currcity','phone','email','doj','position','emptype','dept','aadhaar','pan','bankname','bankbankname','accountno','ifsc','emerphone'];
  let ok = true;
  required.forEach(id => {
    const el = document.getElementById(id);
    if(!el) return;
    if(!el.value.trim()) {
      el.classList.add('error');
      el.scrollIntoView({behavior:'smooth',block:'center'});
      ok = false;
    } else {
      el.classList.remove('error');
    }
  });
  if(!ok) { alert('Please fill all required fields (highlighted in red).'); }
  return ok;
}

// DOCUMENT UPLOAD
function handleUpload(input, boxId, statusId, nameId) {
  const file = input.files[0];
  const box = document.getElementById(boxId);
  const status = document.getElementById(statusId);
  if(file) {
    box.classList.add('uploaded');
    box.querySelector('.upload-icon').textContent = '✅';
    status.textContent = file.name.length > 28 ? file.name.substring(0,25)+'...' : file.name;
    const reqId = boxId.replace('upload-','') + '-req';
    const req = document.getElementById(reqId);
    if(req) req.classList.remove('show');
  }
}

// SUMMARY
function buildSummary() {
  const fields = [
    ['Employee', document.getElementById('fullname')?.value || '—'],
    ['Position', document.getElementById('position')?.value || '—'],
    ['Department', document.getElementById('dept')?.value || '—'],
    ['Date of Joining', document.getElementById('doj')?.value || '—'],
    ['Employment Type', document.getElementById('emptype')?.value || '—'],
    ['Contact', document.getElementById('phone')?.value || '—'],
    ['Email', document.getElementById('email')?.value || '—'],
    ['Bank', document.getElementById('bankbankname')?.value || '—'],
  ];
  const box = document.getElementById('summary-box');
  if(!box) return;
  box.innerHTML = fields.map(([k,val]) => `
    <div style="background:var(--light-gray);border-radius:8px;padding:10px 14px;">
      <div style="font-size:10px;font-weight:700;color:var(--gray);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">${k}</div>
      <div style="font-size:13.5px;font-weight:600;color:var(--dark);">${val}</div>
    </div>
  `).join('');
}

// ======= OTP =======
let generatedOTP = '', otpVerified = false;

function sendOTP() {
  const mob = document.getElementById('otp-mobile').value.trim();
  if(mob.length !== 10) { alert('Please enter a valid 10-digit mobile number.'); return; }
  generatedOTP = String(Math.floor(100000 + Math.random()*900000));
  document.getElementById('otp-mobile-display').textContent = mob;
  document.getElementById('verified-number').textContent = mob;
  document.getElementById('otp-demo-hint').textContent = '🔔 Demo Mode — Your OTP: ' + generatedOTP;
  document.getElementById('otp-input-section').style.display = 'block';
  document.getElementById('send-otp-btn').textContent = '✓ OTP Sent';
  document.getElementById('send-otp-btn').disabled = true;
  document.getElementById('resend-btn').style.display = 'inline-flex';
  document.getElementById('otp-input').focus();
}
function resendOTP() {
  document.getElementById('send-otp-btn').disabled = false;
  document.getElementById('otp-input').value = '';
  document.getElementById('otp-error').style.display = 'none';
  sendOTP();
}
function checkOTPInput() {
  document.getElementById('verify-otp-btn').disabled = document.getElementById('otp-input').value.length < 6;
  document.getElementById('otp-error').style.display = 'none';
}
function verifyOTP() {
  if(document.getElementById('otp-input').value.trim() === generatedOTP) {
    otpVerified = true;
    document.getElementById('otp-input-section').style.display = 'none';
    document.querySelector('.otp-box > div:first-child').style.display = 'none';
    const badge = document.getElementById('otp-verified-badge');
    badge.style.display = 'flex';
    toggleSubmit();
  } else {
    document.getElementById('otp-error').style.display = 'block';
    document.getElementById('otp-input').value = '';
    document.getElementById('verify-otp-btn').disabled = true;
  }
}

// ======= PHOTO CAPTURE =======
function handlePhotoCapture(input) {
  const file = input.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = e => {
    document.getElementById('photo-preview-img').src = e.target.result;
    document.getElementById('photo-preview-img').style.display = 'block';
    document.getElementById('photo-placeholder').style.display = 'none';
    document.getElementById('photo-status').textContent = '✅ Photo captured';
    document.getElementById('photo-status').style.color = 'var(--green)';
  };
  reader.readAsDataURL(file);
}

// ======= TOGGLE SUBMIT =======
function toggleSubmit() {
  const agreed = document.getElementById('final-agree').checked;
  const btn = document.getElementById('submit-btn');
  if(btn) btn.disabled = !(agreed && otpVerified && sigHasSig);
}

// ======= SUBMIT =======
let submissionRef = '', submissionTime = '';
function submitForm() {
  if(!sigHasSig || !otpVerified) { document.getElementById('sig-error').style.display = 'block'; return; }
  document.getElementById('sig-error').style.display = 'none';
  const ref = 'CO-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random()*9000);
  submissionRef = ref;
  submissionTime = new Date().toLocaleString('en-IN', {dateStyle:'long', timeStyle:'medium'});
  document.getElementById('ref-number').textContent = ref;
  document.getElementById('submit-time').textContent = submissionTime;
  showPage(8);
  buildPrintDocument(ref);
}

// ======= ADMIN PIN =======
const ADMIN_PIN = 'CHALO2025';
function verifyAdminPin() {
  if(document.getElementById('admin-pin-input').value === ADMIN_PIN) {
    document.getElementById('admin-pin-section').style.display = 'none';
    document.getElementById('admin-download-section').style.display = 'block';
    document.getElementById('admin-pin-error').style.display = 'none';
  } else {
    document.getElementById('admin-pin-error').style.display = 'block';
    document.getElementById('admin-pin-input').value = '';
  }
}
function lockAdmin() {
  document.getElementById('admin-pin-section').style.display = 'block';
  document.getElementById('admin-download-section').style.display = 'none';
  document.getElementById('admin-pin-input').value = '';
}

// ======= MOBILE LOGIN SAVE =======
function saveMobileLogin() {
  const mob = document.getElementById('login-mobile').value.trim();
  if(mob.length !== 10) { alert('Enter a valid 10-digit mobile number.'); return; }
  document.getElementById('saved-mobile-display').textContent = mob;
  document.getElementById('login-saved-msg').style.display = 'block';
  document.getElementById('login-mobile').disabled = true;
  document.querySelector('#mobile-login-form button').disabled = true;
}

// ======= PRINT DOCUMENT BUILDER =======
function fv(id) { return document.getElementById(id)?.value || '—'; }

function buildPrintDocument(ref) {
  document.getElementById('print-ref').textContent = 'Ref: ' + ref;
  document.getElementById('print-ts').textContent = 'Submitted: ' + submissionTime;
  const sigData = sigCanvas ? sigCanvas.toDataURL() : '';
  const photoImg = document.getElementById('photo-preview-img');
  const photoSrc = (photoImg && photoImg.style.display !== 'none') ? photoImg.src : '';
  const verifiedMob = document.getElementById('verified-number')?.textContent || '—';

  document.getElementById('print-body').innerHTML = `
    <div class="print-section">
      <div class="print-section-title">Employment Details</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Full Name</div><div class="print-field-value">${fv('fullname')}</div></div>
        <div class="print-field"><div class="print-field-label">Date of Joining</div><div class="print-field-value">${fv('doj')}</div></div>
        <div class="print-field"><div class="print-field-label">Position</div><div class="print-field-value">${fv('position')}</div></div>
        <div class="print-field"><div class="print-field-label">Dept</div><div class="print-field-value">${fv('dept')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Employment Type</div><div class="print-field-value">${fv('emptype')}</div></div>
        <div class="print-field"><div class="print-field-label">Employee ID</div><div class="print-field-value">${fv('empid')}</div></div>
        <div class="print-field"><div class="print-field-label">Reporting Manager</div><div class="print-field-value">${fv('manager')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Personal Information</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">DOB</div><div class="print-field-value">${fv('dob')}</div></div>
        <div class="print-field"><div class="print-field-label">Gender</div><div class="print-field-value">${fv('gender')}</div></div>
        <div class="print-field"><div class="print-field-label">Blood Group</div><div class="print-field-value">${fv('bloodgroup')}</div></div>
        <div class="print-field"><div class="print-field-label">Category</div><div class="print-field-value">${fv('category')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field" style="flex:2"><div class="print-field-label">Current Address</div><div class="print-field-value">${fv('curraddr')}, ${fv('currcity')}, ${fv('currstate')} – ${fv('currzip')}</div></div>
        <div class="print-field"><div class="print-field-label">Phone</div><div class="print-field-value">${fv('phone')}</div></div>
        <div class="print-field"><div class="print-field-label">Email</div><div class="print-field-value">${fv('email')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field" style="flex:2"><div class="print-field-label">Permanent Address</div><div class="print-field-value">${fv('permaddr')}, ${fv('permcity')}, ${fv('permstate')} – ${fv('permzip')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Government Identifiers & Bank Details</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Aadhaar (masked)</div><div class="print-field-value">XXXX XXXX ${fv('aadhaar').slice(-4)}</div></div>
        <div class="print-field"><div class="print-field-label">PAN</div><div class="print-field-value">${fv('pan')}</div></div>
        <div class="print-field"><div class="print-field-label">Bank</div><div class="print-field-value">${fv('bankbankname')}</div></div>
        <div class="print-field"><div class="print-field-label">IFSC</div><div class="print-field-value">${fv('ifsc')}</div></div>
      </div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">A/c Holder</div><div class="print-field-value">${fv('bankname')}</div></div>
        <div class="print-field"><div class="print-field-label">A/c No. (masked)</div><div class="print-field-value">XXXX XXXX ${fv('accountno').slice(-4)}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Employment History</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Last Employer</div><div class="print-field-value">${fv('lastemployer')}</div></div>
        <div class="print-field"><div class="print-field-label">Job Title</div><div class="print-field-value">${fv('jobtitle')}</div></div>
        <div class="print-field"><div class="print-field-label">Period</div><div class="print-field-value">${fv('empstart')} → ${fv('empend')}</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Nominee & Emergency Contact</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Nominee</div><div class="print-field-value">${fv('nomname')} (${fv('nomrelation')})</div></div>
        <div class="print-field"><div class="print-field-label">Emergency Contact</div><div class="print-field-value">${fv('emername')} — ${fv('emerphone')} (${fv('emerrelation')})</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Policy Agreements</div>
      <div class="print-row">
        <div class="print-field"><div class="print-field-label">Terms &amp; Conditions</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">NDA</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Rule Book</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Travel Policy</div><div class="print-field-value">✅ Accepted</div></div>
        <div class="print-field"><div class="print-field-label">Future Comms (Email)</div><div class="print-field-value">✅ Acknowledged</div></div>
        <div class="print-field"><div class="print-field-label">Dispute via Email</div><div class="print-field-value">✅ Acknowledged</div></div>
      </div>
    </div>
    <div class="print-section">
      <div class="print-section-title">Signature & Verification</div>
      <div class="print-row" style="align-items:flex-start;gap:32px;">
        <div class="print-field">
          <div class="print-field-label">Employee Signature</div>
          ${sigData ? `<div class="print-sig-box"><img src="${sigData}" style="height:80px;max-width:260px;"></div>` : '<div class="print-field-value">—</div>'}
        </div>
        ${photoSrc ? `<div class="print-field"><div class="print-field-label">Photograph</div><img src="${photoSrc}" style="width:72px;height:96px;object-fit:cover;border:1px solid #ccc;border-radius:4px;"></div>` : ''}
        <div class="print-field">
          <div class="print-field-label">OTP-Verified Mobile</div>
          <div class="print-field-value">+91 ${verifiedMob} ✅</div>
        </div>
      </div>
      <div class="print-meta-row">
        <div class="print-meta-item"><div class="print-meta-label">Reference No.</div><div class="print-meta-value">${ref}</div></div>
        <div class="print-meta-item"><div class="print-meta-label">Submission Time</div><div class="print-meta-value">${submissionTime} IST</div></div>
        <div class="print-meta-item"><div class="print-meta-label">Legal Basis</div><div class="print-meta-value">IT Act 2000 · Indian Contract Act 1872</div></div>
      </div>
    </div>
  `;
}

function printEmployeeCopy() { window.print(); }
function printAdminCopy() { window.print(); }
</script>
@endpush
