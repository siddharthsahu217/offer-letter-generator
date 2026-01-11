<?php
// expects $c array passed in
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 12px;
        line-height: 1.5;
        color: #000;
    }
    .header {
        text-align: center;
        font-weight: bold;
    }
    .small {
        font-size: 10px;
    }
    .section-title {
        font-weight: bold;
        margin-top: 20px;
        text-transform: uppercase;
    }
    .page-break {
        page-break-before: always;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    td {
        padding: 6px;
        vertical-align: top;
    }
</style>
</head>

<body>

<div class="header">
    <?= $companyName ?><br>
    <span class="small">
        <?= $companyWebsite ?> | <?= $companyEmail ?><br>
        <?= $companyAddress ?>
    </span>
</div>

<hr>

<p>
To,<br>
<b><?= h($c['name']) ?></b><br><br>
<b>Date:</b> <?= $today ?><br>
<b>REF ID:</b> <?= h($refId) ?>
</p>

<p><b>Subject:</b> Letter of Intent (LOI) – Mandatory Training & Conditional Engagement</p>

<p>Dear <?= h($c['name']) ?>,</p>

<p>
With reference to your application and technical evaluation, <?= $companyName ?> is pleased
to issue this Letter of Intent (LOI) for engagement under the following terms.
</p>

<div class="section-title">1. Engagement Details</div>
<table border="1">
<tr><td>Designation</td><td><?= h($designation) ?></td></tr>
<tr><td>Department</td><td><?= $department ?></td></tr>
<tr><td>Engagement Type</td><td><?= $engagementType ?></td></tr>
<tr><td>Mode of Work</td><td><?= $workMode ?></td></tr>
<tr><td>Training DOJ</td><td><?= $doj ?></td></tr>
<tr><td>Working Hours</td><td><?= $workingHours ?></td></tr>
<tr><td>Reporting Authority</td><td><?= $reportingTo ?></td></tr>
</table>

<div class="section-title">2. Mandatory Training Period</div>
<ul>
    <li>Training Duration: <?= $trainingDays ?></li>
    <li>Training is compulsory and performance-based</li>
    <li>Continuation depends on successful completion</li>
</ul>

<p><b>Training Stipend:</b> ₹<?= number_format($trainingStipend) ?> (Payable after completion)</p>

<div class="section-title">3. Post-Training Monthly Payment</div>
<table border="1">
<tr><td>Fixed Pay</td><td>₹<?= number_format($salary['fixed']) ?></td></tr>
<tr><td>Variable Pay</td><td>₹<?= number_format($salary['variable']) ?></td></tr>
<tr><td>Attendance Bonus</td><td>₹<?= number_format($salary['attendance']) ?></td></tr>
<tr><td>Project Incentive</td><td>₹<?= number_format($salary['incentive']) ?></td></tr>
<tr><td>Internet Allowance</td><td>₹<?= number_format($salary['allowance']) ?></td></tr>
<tr><td><b>Total</b></td><td><b>₹<?= number_format($salary['total']) ?></b></td></tr>
</table>

<div class="section-title">4. Scope of Work</div>
<ul>
    <li>Android & Web Application Development</li>
    <li>API Integration & Backend Coordination</li>
    <li>Debugging, Optimization & Documentation</li>
</ul>

<div class="page-break"></div>

<div class="section-title">5. Confidentiality & Conduct</div>
<p>
You shall strictly maintain confidentiality of all source code, credentials,
and company data. Any breach will result in immediate termination and legal action.
</p>

<div class="section-title">6. Termination Policy</div>
<p>
The Company reserves the right to terminate engagement without notice in case of
misconduct, breach, or non-performance.
</p>

<div class="section-title">7. Governing Law</div>
<p>
This LOI shall be governed by the laws of India. Jurisdiction shall be Ludhiana, Punjab.
</p>

<p><b>Acceptance & Confirmation</b></p>
<p>
Please confirm acceptance by replying “ACCEPTED”.
</p>

<p>
Warm Regards,<br>
<b>HR Team</b><br>
<?= $companyName ?>
</p>

<hr>

<p class="small">
System Generated Document<br>
RFID: <?= $rfid ?>
</p>

</body>
</html>
