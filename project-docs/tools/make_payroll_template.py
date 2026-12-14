import sys, csv
from openpyxl import Workbook
from openpyxl.styles import Font, PatternFill, Alignment
from openpyxl.worksheet.datavalidation import DataValidation
out = sys.argv[1]
H = ['Employee name','Monthly gross salary','Monthly basic salary (SSF)','Fund (SSF / PF / None)','Employee PF + CIT a month (PF)','Employer PF a month (PF)','Extra CIT a month (SSF)','Bonus a year','Months paid (1-12)','Woman, salary only income (Yes/No)','Life insurance a year','Health insurance a year','House insurance a year',"Children's tuition fees a year",'Remote area (A/B/C/D/E)']
EX = [
 ['Example: Sita Sharma',85000,50000,'SSF','','',2000,85000,12,'Yes',25000,15000,'','',''],
 ['Example: Ram Thapa',120000,'','PF',12000,12000,'',120000,12,'No',40000,20000,5000,60000,''],
 ['Example: Hari Rai',45000,'','None','','','',45000,6,'No','','','','','C'],
]
wb = Workbook(); ws = wb.active; ws.title = 'Employees'
ws.append(H)
for r in EX: ws.append(r)
navy = PatternFill('solid', fgColor='142B49')
for c in ws[1]:
    c.font = Font(bold=True, color='FFFFFF'); c.fill = navy; c.alignment = Alignment(wrap_text=True, vertical='center')
ws.row_dimensions[1].height = 45
for i, w in enumerate([24,14,14,12,14,14,13,12,10,14,12,12,12,14,12], 1):
    ws.column_dimensions[ws.cell(1, i).column_letter].width = w
for row in ws.iter_rows(min_row=2, max_row=500, min_col=2, max_col=14):
    for c in row:
        if c.column not in (4, 9, 10): c.number_format = '#,##0'
for row in ws.iter_rows(min_row=2, max_row=4):
    for c in row: c.font = Font(italic=True, color='777777')
ws.freeze_panes = 'B2'
def dv(formula, rng, prompt):
    d = DataValidation(type='list', formula1=formula, allow_blank=True, showErrorMessage=True, errorTitle='Check the value', error=prompt)
    d.add(rng); ws.add_data_validation(d)
dv('"SSF,PF,None"', 'D2:D500', 'Choose SSF, PF or None')
dv('"Yes,No"', 'J2:J500', 'Choose Yes or No')
dv('"1,2,3,4,5,6,7,8,9,10,11,12"', 'I2:I500', 'Months paid must be 1 to 12')
dv('"A,B,C,D,E"', 'O2:O500', 'Remote area category A to E, or leave blank')
h = wb.create_sheet('How to fill')
notes = [
 ['Payroll tax template, FY 2083/84 (Alpha Financial Solutions & IT Services)'],[''],
 ['1. Fill one row per employee on the Employees sheet. Delete the three grey example rows.'],
 ['2. Amounts are in rupees, numbers only. Leave a box blank if it does not apply.'],
 ['3. Monthly gross salary: basic plus allowances, before deductions.'],
 ['4. Fund: SSF, PF (provident fund / CIT) or None.'],
 ['   SSF members: monthly basic salary (blank = 60% of gross) and any extra CIT they pay.'],
 ['   PF members: the employee\'s own PF + CIT a month, and the employer\'s PF a month.'],
 ['5. Bonus a year: Dashain bonus and other yearly payments.'],
 ['6. Months paid: less than 12 for staff who joined or left during the year.'],
 ['7. Woman, salary only income: Yes gives the 10% rebate.'],
 ['8. Insurance and tuition: yearly premiums and fees paid. Caps are applied automatically.'],
 ['9. Remote area: category A, B, C, D or E, or blank.'],
 ['10. Save as .xlsx (or CSV) and upload it on the Payroll Tax Calculator page.'],[''],
 ['The file is read in your browser only. Nothing is uploaded to a server.'],
]
for n in notes: h.append(n)
h['A1'].font = Font(bold=True, size=13); h.column_dimensions['A'].width = 110
wb.save(out + '.xlsx')
with open(out + '.csv', 'w', newline='', encoding='utf-8-sig') as f:
    w = csv.writer(f); w.writerow(H); [w.writerow(r) for r in EX]
print('ok')
