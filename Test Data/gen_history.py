import random, datetime as dt
import pymysql

rnd = random.Random(20261206)
db = pymysql.connect(host='localhost', user='root', database='rpms', unix_socket='/run/mysqld/mysqld.sock',
                     autocommit=False, charset='utf8mb4')
cur = db.cursor()

PASS_HASH = '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO'
NOW = dt.datetime(2026, 12, 6, 9, 0, 0)
COORD = 1
PERIODS = {6: 2023, 7: 2024, 8: 2025}
TARGET_STUDENTS = 100

FIRST = ['Nimesh', 'Dilshan', 'Kavindu', 'Sanduni', 'Hasini', 'Thisara', 'Ishan', 'Lakshan', 'Nadeeka', 'Pavithra',
         'Chamod', 'Dulani', 'Kasuni', 'Rukshan', 'Janith', 'Amaya', 'Sachini', 'Dasun', 'Oshadi', 'Ravindi',
         'Buddhika', 'Menaka', 'Tharindu', 'Yohani', 'Supun', 'Imesha', 'Gimhani', 'Nuwan', 'Sewmi', 'Charith',
         'Vidura', 'Anjalee', 'Hirushi', 'Lahiru', 'Shanika', 'Dinuka', 'Madura', 'Pubudu', 'Thilini', 'Ayesh',
         'Kalpani', 'Roshan', 'Subashini', 'Arjun', 'Kavitha', 'Prasanna', 'Rizwan', 'Fathima', 'Ahamed', 'Nilushi']
LAST = ['Perera', 'Fernando', 'Silva', 'Jayasinghe', 'Bandara', 'Wijesinghe', 'Gunasekara', 'Dias', 'Rajapaksha',
        'Senanayake', 'Herath', 'Karunaratne', 'Amarasinghe', 'Pathirana', 'Weerasinghe', 'Ratnayake', 'Jayawardena',
        'Samarasinghe', 'Liyanage', 'De Silva', 'Abeywickrama', 'Dissanayake', 'Madushanka', 'Rathnayake',
        'Wickramasinghe', 'Gamage', 'Kumara', 'Mohamed', 'Nadarajah', 'Sivakumar']

APPROACHES = [
    ('Predicting', 'Artificial Intelligence and Machine Learning'), ('Detecting', 'Artificial Intelligence and Machine Learning'),
    ('Classifying', 'Natural Language Processing'), ('Evaluating', 'Software Engineering'),
    ('Designing', 'Information Systems'), ('Securing', 'Cybersecurity'),
    ('Optimising', 'Cloud Computing'), ('Modelling', 'Data Science'),
    ('Automating', 'Software Engineering'), ('Assessing', 'Information Systems'),
    ('Monitoring', 'Internet of Things'), ('Visualising', 'Data Science')]
DOMAINS = [
    'Student Dropout Risk in Sri Lankan Universities', 'Sinhala and Tamil Social Media Text', 'Small Business Web Applications',
    'Mobile Banking Transactions', 'University Examination Scheduling', 'Smart Agriculture Sensor Networks',
    'Hospital Appointment Systems', 'Public Transport Passenger Demand', 'Online Learning Platform Engagement',
    'E-Commerce Customer Churn', 'Microservice Deployment Pipelines', 'Enterprise Password Practices',
    'Electricity Consumption Patterns', 'Tourism Review Sentiment', 'Library Resource Recommendation',
    'Software Defect Reports', 'Digital Payment Fraud Patterns', 'Disaster Early-Warning Messages',
    'Remote Work Productivity', 'Cloud Cost Allocation']

SUP_NEW = [('Dr. Chaminda Rajapaksha', 'Computer Science', 'Software Engineering, Software Testing, DevOps'),
           ('Dr. Anoma Karunaratne', 'Information Systems', 'Enterprise Systems, Business Process Management, ERP'),
           ('Prof. Lalith Amarasinghe', 'Computer Science', 'Distributed Systems, Cloud Computing, Parallel Processing'),
           ('Dr. Shiranthi Pathirana', 'Computer Science', 'Data Mining, Educational Data Science, Predictive Analytics'),
           ('Dr. Mahesh Weerasinghe', 'Information Systems', 'E-Government, Digital Transformation, IS Adoption'),
           ('Dr. Nilanthi Ratnayake', 'Computer Science', 'Computer Vision, Deep Learning, Medical Imaging'),
           ('Prof. Dinesh Liyanage', 'Computer Science', 'Network Security, Intrusion Detection, Blockchain'),
           ('Dr. Ruvini De Silva', 'Information Systems', 'Human-Computer Interaction, UX Research, Accessibility'),
           ('Dr. Janaka Dissanayake', 'Computer Science', 'Embedded Systems, IoT, Wireless Sensor Networks'),
           ('Dr. Sumudu Gamage', 'Information Systems', 'Financial Technology, Mobile Payments, Risk Analytics')]

# Outcome mix per year: PASSED, FAILED, WITHDRAWN, INCOMPLETE, NONE  (differs by year so trends exist)
MIX = {6: [0.74, 0.09, 0.06, 0.05, 0.06],
       7: [0.82, 0.05, 0.05, 0.03, 0.05],
       8: [0.69, 0.11, 0.07, 0.06, 0.07]}
MARK_SHIFT = {6: 0.0, 7: 3.0, 8: -2.5}
LATE_P = {6: 0.20, 7: 0.14, 8: 0.23}
ELIG_NO_PROJECT = {6: 3, 7: 2, 8: 4}
INELIGIBLE_NEW = 16

REMARKS = {'PASSED': 'Successfully completed the research project and satisfied the assessment requirements.',
           'FAILED': 'Final assessment completed, but the required pass criteria were not achieved.',
           'WITHDRAWN': 'Research project officially withdrawn before final completion.',
           'INCOMPLETE': 'Required project work or assessment components were not completed.'}


def d(s):
    return dt.datetime.strptime(s, '%Y-%m-%d') if isinstance(s, str) else dt.datetime(s.year, s.month, s.day)


def at(day, hour=None):
    h = hour if hour is not None else rnd.randint(9, 17)
    return day.replace(hour=h, minute=rnd.randint(0, 59), second=0)


def grade_for(mark):
    for lo, g in [(90, 'A+'), (85, 'A'), (80, 'A-'), (75, 'B+'), (70, 'B'), (65, 'B-'), (60, 'C+'), (55, 'C'), (50, 'C-'), (40, 'D')]:
        if mark >= lo:
            return g
    return 'F'


def wchoice(items, weights):
    return rnd.choices(items, weights=weights, k=1)[0]


# ---------------------------------------------------------------- supervisors
new_sup_ids = []
for i, (name, dept, interests) in enumerate(SUP_NEW, start=1):
    cur.execute("SELECT user_id FROM users WHERE email=%s", (f'supervisor.new.{i:02d}@rpms.local',))
    row = cur.fetchone()
    if row:
        new_sup_ids.append(row[0]); continue
    cur.execute("INSERT INTO users (full_name,email,password_hash,role,registration_no,department,is_eligible,is_active,created_at,updated_at)"
                " VALUES (%s,%s,%s,'SUPERVISOR',%s,%s,0,1,%s,%s)",
                (name, f'supervisor.new.{i:02d}@rpms.local', PASS_HASH, f'STF-{100 + i}', dept, '2023-08-01 09:00:00', '2023-08-01 09:00:00'))
    uid = cur.lastrowid
    new_sup_ids.append(uid)
    cur.execute("INSERT INTO supervisor_profiles (user_id,research_interests,supervision_conditions,max_slots) VALUES (%s,%s,%s,8)",
                (uid, interests, 'Can supervise up to 8 projects. Requires regular progress meetings.'))

old_sup_ids = [544, 545, 546, 547, 548]
all_sup = old_sup_ids + new_sup_ids
cur.execute("UPDATE supervisor_period_profiles SET max_slots=8, supervision_conditions=REPLACE(supervision_conditions,'up to 5','up to 8') WHERE period_id IN (6,7,8) AND user_id IN (544,545,546,547,548)")
cur.execute("UPDATE supervisor_profiles SET max_slots=8, supervision_conditions=REPLACE(supervision_conditions,'up to 5','up to 8') WHERE user_id IN (544,545,546,547,548)")

for pid in PERIODS:
    for (uid, (name, dept, interests)) in zip(new_sup_ids, SUP_NEW):
        cur.execute("INSERT IGNORE INTO research_period_users (period_id,user_id,role,is_eligible,is_active,created_at) VALUES (%s,%s,'SUPERVISOR',0,1,%s)",
                    (pid, uid, f'{PERIODS[pid]}-08-15 09:00:00'))
        cur.execute("INSERT IGNORE INTO supervisor_period_profiles (period_id,user_id,research_interests,supervision_conditions,max_slots,is_confirmed,created_at,updated_at)"
                    " VALUES (%s,%s,%s,%s,8,1,%s,%s)",
                    (pid, uid, interests, 'Can supervise up to 8 projects. Requires regular progress meetings.',
                     f'{PERIODS[pid]}-08-20 09:00:00', f'{PERIODS[pid]}-08-25 09:00:00'))

# ---------------------------------------------------------------- per period
cur.execute("SELECT registration_no FROM users")
used_reg = set(r[0] for r in cur.fetchall())
summary = {}

for pid, year in PERIODS.items():
    cur.execute("SELECT COUNT(*) FROM research_period_users WHERE period_id=%s AND role='STUDENT'", (pid,))
    have = cur.fetchone()[0]
    need = TARGET_STUDENTS - have
    if need <= 0:
        print('period', pid, 'already has', have, 'students'); continue

    cur.execute("SELECT title,due_date,milestone_id FROM milestones WHERE period_id=%s AND status='PUBLISHED' ORDER BY due_date", (pid,))
    ms = cur.fetchall()
    ms_title = {t: (d(due), mid) for t, due, mid in ms}
    ms_order = [(t, d(due), mid) for t, due, mid in ms]
    prop_due = ms_title['Proposal Submission'][0]
    lit_due = ms_title['Literature Review'][0]
    fin_due = ms_title['Final Report Submission'][0]
    meth_due = ms_title['Methodology and Design'][0]

    n_inelig = INELIGIBLE_NEW
    n_nop = ELIG_NO_PROJECT[pid]
    n_proj = need - n_inelig - n_nop

    # ---- students
    cur.execute("SELECT MAX(CAST(SUBSTRING_INDEX(SUBSTRING(email,14),'@',1) AS UNSIGNED)) FROM users WHERE email LIKE %s", (f'student.{year}.%',))
    email_n = (cur.fetchone()[0] or 20)
    reg_n = 200
    students = []   # (uid, eligible, has_project)
    kinds = ['P'] * n_proj + ['N'] * n_nop + ['I'] * n_inelig
    rnd.shuffle(kinds)
    for k in kinds:
        reg_n += 1
        email_n += 1
        dept_code, dept = ('CS', 'Computer Science') if rnd.random() < 0.55 else ('IS', 'Information Systems')
        reg = f'{year}{dept_code}{reg_n}'
        while reg in used_reg:
            reg_n += 1
            reg = f'{year}{dept_code}{reg_n}'
        used_reg.add(reg)
        name = f'{rnd.choice(FIRST)} {rnd.choice(LAST)}'
        elig = 0 if k == 'I' else 1
        cur.execute("INSERT INTO users (full_name,email,password_hash,role,registration_no,department,is_eligible,is_active,created_at,updated_at)"
                    " VALUES (%s,%s,%s,'STUDENT',%s,%s,%s,1,%s,%s)",
                    (name, f'student.{year}.{email_n:02d}@rpms.local', PASS_HASH, reg, dept, elig, f'{year}-08-20 10:00:00', f'{year}-08-20 10:00:00'))
        uid = cur.lastrowid
        cur.execute("INSERT INTO research_period_users (period_id,user_id,role,is_eligible,is_active,created_at) VALUES (%s,%s,'STUDENT',%s,1,%s)",
                    (pid, uid, elig, f'{year}-08-25 10:00:00'))
        students.append((uid, k))

    # ---- projects
    topics = [(a, ar, dm) for a, ar in APPROACHES for dm in DOMAINS]
    rnd.shuffle(topics)
    topic_i = 0
    load = {s: 0 for s in all_sup}
    cur.execute("SELECT supervisor_id,COUNT(*) FROM projects WHERE period_id=%s AND is_deleted=0 AND supervisor_id IS NOT NULL GROUP BY 1", (pid,))
    for s, c in cur.fetchall():
        load[s] = c
    weights = dict(zip(all_sup, [3, 3, 2.5, 2, 2, 2, 2, 1.5, 1.5, 1.5, 1.2, 1.2, 1, 1, 0.8]))
    label = f'{year}/{year + 1}'
    mix = MIX[pid]
    counts = {'PASSED': 0, 'FAILED': 0, 'WITHDRAWN': 0, 'INCOMPLETE': 0, 'NONE': 0}
    no_sup_left = 2
    first_nop_deleted = True

    for uid, k in students:
        if k == 'I':
            continue
        if k == 'N':
            if first_nop_deleted:   # one deleted project, must NOT count anywhere
                first_nop_deleted = False
                a, ar, dm = topics[topic_i]; topic_i += 1
                cur.execute("INSERT INTO projects (period_id,student_id,supervisor_id,title,research_area,description,status,is_deleted,deleted_by,deleted_at,deletion_reason,created_at,updated_at)"
                            " VALUES (%s,%s,NULL,%s,%s,%s,'DRAFT',1,%s,%s,%s,%s,%s)",
                            (pid, uid, f'{a} {dm} ({label})', ar,
                             f'Draft topic abandoned before supervisor allocation. This is a synthetic research project record for the {label} academic cohort.',
                             COORD, f'{year}-10-20 11:00:00', 'Project removed by the coordinator at the student\'s request.',
                             f'{year}-09-12 10:00:00', f'{year}-10-20 11:00:00'))
            continue

        a, ar, dm = topics[topic_i]; topic_i += 1
        title = f'{a} {dm} ({label})'
        outcome = wchoice(['PASSED', 'FAILED', 'WITHDRAWN', 'INCOMPLETE', 'NONE'], mix)

        # shape of the project
        supervisor = None
        stage = None   # final project status
        if outcome == 'WITHDRAWN' and no_sup_left > 0 and rnd.random() < 0.35:
            no_sup_left -= 1
            stage = 'AWAITING_SUPERVISOR'
        elif outcome == 'WITHDRAWN':
            stage = rnd.choice(['SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 'IN_PROGRESS'])
        elif outcome in ('PASSED', 'FAILED'):
            stage = 'COMPLETED'
        elif outcome == 'INCOMPLETE':
            stage = wchoice(['REVISION_REQUIRED', 'IN_PROGRESS', 'FINAL_SUBMITTED'], [0.4, 0.35, 0.25])
        else:
            stage = wchoice(['FINAL_SUBMITTED', 'IN_PROGRESS'], [0.6, 0.4])

        if stage != 'AWAITING_SUPERVISOR':
            avail = [s for s in all_sup if load[s] < 8]
            supervisor = wchoice(avail, [weights[s] for s in avail])
            load[supervisor] += 1
        counts[outcome] += 1

        created = d(f'{year}-09-01') + dt.timedelta(days=rnd.randint(2, 30))
        # revisions on the proposal
        n_rev = wchoice([0, 1, 2, 3], [0.74, 0.17, 0.07, 0.02]) if stage not in ('AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED') else 0
        if stage == 'REVISION_REQUIRED':
            n_rev = max(n_rev, 1)

        # ---- timeline / history
        hist = []
        t = created
        hist.append((None, 'DRAFT', uid, 'Research project created by student.', at(t, 10)))
        t += dt.timedelta(days=rnd.randint(1, 4))
        hist.append(('DRAFT', 'AWAITING_SUPERVISOR', uid, 'Student submitted the project for supervisor allocation.', at(t, 11)))
        if stage != 'AWAITING_SUPERVISOR':
            t += dt.timedelta(days=rnd.randint(2, 8))
            hist.append(('AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', supervisor, 'Supervisor accepted the supervision invitation.', at(t, 12)))

        subs = []  # dict(type, title, status, stage, versions=[(no,late,submitted_at)], supervisor)
        prop_versions = []
        if stage not in ('AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED'):
            first_late = rnd.random() < LATE_P[pid]
            if first_late:
                sd = prop_due + dt.timedelta(days=rnd.randint(1, 7))
            else:
                sd = prop_due - dt.timedelta(days=rnd.randint(1, 38))
            sd = max(sd, t + dt.timedelta(days=5))
            sd = at(sd)
            prop_versions.append((1, int(first_late), sd))
            hist.append(('SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', uid, 'Student submitted the research proposal.', sd))
            cur_t = sd
            for r in range(n_rev):
                rt = at(cur_t + dt.timedelta(days=rnd.randint(4, 9)))
                hist.append(('PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', supervisor, 'Supervisor requested revisions to the proposal.', rt))
                if stage == 'REVISION_REQUIRED' and r == n_rev - 1:
                    cur_t = rt
                    break
                nt = at(rt + dt.timedelta(days=rnd.randint(6, 14)))
                late = int(rnd.random() < 0.10)
                prop_versions.append((len(prop_versions) + 1, late, nt))
                hist.append(('REVISION_REQUIRED', 'PROPOSAL_SUBMITTED', uid, 'Student resubmitted the revised proposal.', nt))
                cur_t = nt
            t = cur_t

            if stage == 'REVISION_REQUIRED':
                prop_status = 'REVISION_REQUESTED'
            elif stage == 'PROPOSAL_SUBMITTED':
                prop_status = 'SUBMITTED'
            else:
                prop_status = 'APPROVED'
            subs.append(dict(type='PROPOSAL', title=f'Research Proposal - {title}', status=prop_status, stage='DRAFT', versions=prop_versions))

        has_doc = stage in ('IN_PROGRESS', 'FINAL_SUBMITTED', 'COMPLETED') and not (outcome == 'WITHDRAWN' and rnd.random() < 0.4)
        has_final = stage in ('FINAL_SUBMITTED', 'COMPLETED')
        if stage in ('IN_PROGRESS', 'FINAL_SUBMITTED', 'COMPLETED'):
            t = at(t + dt.timedelta(days=rnd.randint(10, 25)))
            hist.append(('PROPOSAL_SUBMITTED', 'IN_PROGRESS', uid, 'Project progressed to the research implementation stage.', t))
            if has_doc:
                dlate = int(rnd.random() < LATE_P[pid])
                dd = (lit_due + dt.timedelta(days=rnd.randint(1, 7))) if dlate else (lit_due - dt.timedelta(days=rnd.randint(2, 40)))
                dd = at(max(dd, t + dt.timedelta(days=7)))
                dv = [(1, dlate, dd)]
                if rnd.random() < 0.18:
                    dv.append((2, int(rnd.random() < 0.1), at(dd + dt.timedelta(days=rnd.randint(8, 16)))))
                subs.append(dict(type='DOCUMENT', title=f'Research Progress Document - {title}',
                                 status='APPROVED' if has_final else 'SUBMITTED', stage='DRAFT', versions=dv))
            if has_final:
                flate = int(rnd.random() < LATE_P[pid] * 0.85)
                fd = (fin_due + dt.timedelta(days=rnd.randint(1, 6))) if flate else (fin_due - dt.timedelta(days=rnd.randint(2, 45)))
                fd = at(max(fd, meth_due + dt.timedelta(days=10)))
                fv = [(1, flate, fd)]
                if rnd.random() < 0.15:
                    fv.append((2, int(rnd.random() < 0.1), at(min(fd + dt.timedelta(days=rnd.randint(5, 12)), d(f'{year + 1}-08-26')))))
                hist.append(('IN_PROGRESS', 'FINAL_SUBMITTED', uid, 'Student submitted the final research report.', fv[0][2]))
                subs.append(dict(type='FINAL_REPORT', title=f'Final Research Report - {title}',
                                 status='APPROVED' if stage == 'COMPLETED' else 'SUBMITTED', stage='FINAL', versions=fv))
                if stage == 'COMPLETED':
                    result_date = d(f'{year + 1}-08-{rnd.randint(15, 25)}')
                    done_at = max(result_date - dt.timedelta(days=rnd.randint(2, 12)), d(fv[-1][2]) + dt.timedelta(days=2))
                    result_date = max(result_date, done_at)
                    hist.append(('FINAL_SUBMITTED', 'COMPLETED', COORD, 'Coordinator recorded the completed project workflow.',
                                 at(done_at, 10)))

        cur.execute("INSERT INTO projects (period_id,student_id,supervisor_id,title,research_area,description,status,is_deleted,created_at,updated_at)"
                    " VALUES (%s,%s,%s,%s,%s,%s,%s,0,%s,%s)",
                    (pid, uid, supervisor, title, ar,
                     f'Investigating {a.lower()} approaches for {dm.lower()}. This is a synthetic research project record for the {label} academic cohort.',
                     stage, at(created, 10), hist[-1][4]))
        proj_id = cur.lastrowid

        for frm, to, by, note, when in hist:
            cur.execute("INSERT INTO project_status_history (project_id,from_status,to_status,changed_by,note,changed_at) VALUES (%s,%s,%s,%s,%s,%s)",
                        (proj_id, frm, to, by, note, when))

        # ---- submissions, versions, feedback
        for s in subs:
            nv = len(s['versions'])
            cur.execute("INSERT INTO submissions (project_id,type,deadline_id,title,status,current_version,created_at,updated_at,submission_stage)"
                        " VALUES (%s,%s,NULL,%s,%s,%s,%s,%s,%s)",
                        (proj_id, s['type'], s['title'], s['status'], nv, s['versions'][0][2], s['versions'][-1][2], s['stage']))
            sub_id = cur.lastrowid
            for (vno, late, sat) in s['versions']:
                kind = {'PROPOSAL': 'research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes',
                        'DOCUMENT': 'research document presents the literature review, research methodology, implementation progress and relevant findings',
                        'FINAL_REPORT': 'final dissertation documents the completed research, literature review, methodology, implementation, results, discussion and conclusions'}[s['type']]
                notes = 'Initial document version submitted for academic review.' if vno == 1 else \
                    f'Revised version {vno} addressing the supervisor\'s feedback.'
                cur.execute("INSERT INTO submission_versions (submission_id,version_no,summary,change_notes,file_path,original_filename,file_size,is_late,created_at,submitted_at)"
                            " VALUES (%s,%s,%s,%s,NULL,NULL,NULL,%s,%s,%s)",
                            (sub_id, vno, f'This {kind} for {title}.', notes, late, sat, sat))
                ver_id = cur.lastrowid
                last = vno == nv
                if last and s['status'] == 'SUBMITTED':
                    continue   # awaiting review
                if not last:
                    dec, txt = 'REVISION_REQUESTED', 'Please revise the submission and address the comments raised before resubmitting.'
                elif s['status'] == 'REVISION_REQUESTED':
                    dec, txt = 'REVISION_REQUESTED', 'Revisions are required before the submission can be approved. Please address the comments raised.'
                else:
                    dec, txt = 'APPROVED', f'The submitted {s["type"].lower()} has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.'
                cur.execute("INSERT INTO feedback (reviewer_id,version_id,report_id,comment,decision,created_at) VALUES (%s,%s,NULL,%s,%s,%s)",
                            (supervisor, ver_id, txt, dec, at(sat + dt.timedelta(days=rnd.randint(3, 9)))))

        # ---- milestones
        if outcome == 'PASSED':
            done = 8
        elif outcome == 'FAILED':
            done = rnd.choice([6, 7, 7, 8])
        elif outcome == 'WITHDRAWN':
            done = {'AWAITING_SUPERVISOR': 0, 'SUPERVISOR_ASSIGNED': 0, 'PROPOSAL_SUBMITTED': 1, 'IN_PROGRESS': rnd.randint(2, 4)}[stage]
        elif outcome == 'INCOMPLETE':
            done = {'REVISION_REQUIRED': 0, 'IN_PROGRESS': rnd.randint(3, 5), 'FINAL_SUBMITTED': rnd.randint(6, 7)}[stage]
        else:
            done = 7 if stage == 'FINAL_SUBMITTED' else rnd.randint(4, 5)
        for idx, (mt, mdue, mid) in enumerate(ms_order):
            if idx < done:
                comp = at(mdue + dt.timedelta(days=rnd.randint(-14, 5)))
                cur.execute("INSERT INTO project_milestones (project_id,milestone_id,status,completed_at,updated_by,updated_at) VALUES (%s,%s,'COMPLETED',%s,%s,%s)",
                            (proj_id, mid, comp, supervisor or COORD, comp))
            else:
                st = 'IN_PROGRESS' if (idx == done and stage not in ('AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED') and rnd.random() < 0.5) else 'PENDING'
                cur.execute("INSERT INTO project_milestones (project_id,milestone_id,status,completed_at,updated_by,updated_at) VALUES (%s,%s,%s,NULL,NULL,%s)",
                            (proj_id, mid, st, at(created, 9)))

        # ---- result
        if outcome != 'NONE':
            if outcome == 'PASSED':
                mark = round(min(98, max(50, rnd.gauss(74 + MARK_SHIFT[pid], 9))), 0)
            elif outcome == 'FAILED':
                mark = float(rnd.randint(22, 49))
            else:
                mark = None
            rd = result_date if stage == 'COMPLETED' else d(f'{year + 1}-08-{rnd.randint(15, 25)}')
            cur.execute("INSERT INTO project_results (project_id,outcome,final_grade,final_mark,result_date,remarks,recorded_by,created_at) VALUES (%s,%s,%s,%s,%s,%s,%s,%s)",
                        (proj_id, outcome, grade_for(mark) if mark is not None else None, mark, rd.date(), REMARKS[outcome], COORD, NOW))

    summary[label] = dict(new_students=len(students), new_projects=n_proj, outcomes=counts)

db.commit()
print(summary)
