"""Build the four download PDFs for alpha-core/assets/downloads/."""
import sys
from reportlab.lib.pagesizes import A4
from reportlab.lib import colors
from reportlab.lib.units import mm
from reportlab.lib.styles import ParagraphStyle
from reportlab.platypus import (BaseDocTemplate, PageTemplate, Frame, Paragraph, Spacer,
                                Table, TableStyle, KeepTogether)

OUT = sys.argv[1]
NAVY = colors.HexColor('#142B49')
GOLD = colors.HexColor('#C8A45D')
RULE = colors.HexColor('#DDE1E6')
GREY = colors.HexColor('#F4F5F7')
INK = colors.HexColor('#1E2633')
SOFT = colors.HexColor('#4D5868')

base = ParagraphStyle('base', fontName='Helvetica', fontSize=9.5, leading=13, textColor=INK)
small = ParagraphStyle('small', parent=base, fontSize=8.2, leading=11, textColor=SOFT)
cell = ParagraphStyle('cell', parent=base, fontSize=9, leading=12)
cellb = ParagraphStyle('cellb', parent=cell, fontName='Helvetica-Bold', textColor=NAVY)
h1 = ParagraphStyle('h1', parent=base, fontName='Helvetica-Bold', fontSize=18, leading=22, textColor=NAVY, spaceAfter=4)
h2 = ParagraphStyle('h2', parent=base, fontName='Helvetica-Bold', fontSize=11.5, leading=15, textColor=NAVY, spaceBefore=10, spaceAfter=4)
lede = ParagraphStyle('lede', parent=base, fontSize=10, leading=14, textColor=SOFT, spaceAfter=8)

FOOT = ('Alpha Financial Solutions & IT Services Pvt. Ltd.  |  Ward No. 10, Anamnagar, Kathmandu  |  '
        '+977 986-1331823 (phone, WhatsApp, Viber)  |  info.alpha76@gmail.com')


def page(canvas, doc):
    w, h = A4
    canvas.saveState()
    canvas.setFillColor(NAVY)
    canvas.rect(0, h - 16 * mm, w, 16 * mm, stroke=0, fill=1)
    canvas.setFillColor(colors.white)
    canvas.setFont('Helvetica-Bold', 10.5)
    canvas.drawString(18 * mm, h - 10 * mm, 'Alpha Financial Solutions')
    canvas.setFont('Helvetica', 8.5)
    canvas.drawRightString(w - 18 * mm, h - 10 * mm, doc.title_right)
    canvas.setFillColor(GOLD)
    canvas.rect(0, h - 17 * mm, w, 1 * mm, stroke=0, fill=1)
    canvas.setStrokeColor(RULE)
    canvas.line(18 * mm, 16 * mm, w - 18 * mm, 16 * mm)
    canvas.setFillColor(SOFT)
    canvas.setFont('Helvetica', 7.3)
    canvas.drawString(18 * mm, 11.5 * mm, FOOT)
    canvas.drawString(18 * mm, 7.8 * mm, doc.note)
    canvas.drawRightString(w - 18 * mm, 7.8 * mm, 'Page %d' % doc.page)
    canvas.restoreState()


def build(name, title_right, note, story):
    doc = BaseDocTemplate(f'{OUT}/{name}', pagesize=A4, leftMargin=18 * mm, rightMargin=18 * mm,
                          topMargin=26 * mm, bottomMargin=22 * mm, title=title_right,
                          author='Alpha Financial Solutions & IT Services Pvt. Ltd.')
    doc.title_right = title_right
    doc.note = note
    frame = Frame(doc.leftMargin, doc.bottomMargin, doc.width, doc.height, id='f')
    doc.addPageTemplates([PageTemplate(id='p', frames=[frame], onPage=page)])
    doc.build(story)


def table(rows, widths, head=True, check=False):
    data = []
    for i, r in enumerate(rows):
        st = cellb if (head and i == 0) else cell
        data.append([Paragraph(str(c), st) for c in r])
    t = Table(data, colWidths=[w * mm for w in widths], repeatRows=1 if head else 0)
    style = [
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('LINEBELOW', (0, 0), (-1, -1), 0.5, RULE),
        ('TOPPADDING', (0, 0), (-1, -1), 4),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 5),
        ('LEFTPADDING', (0, 0), (-1, -1), 4),
        ('RIGHTPADDING', (0, 0), (-1, -1), 6),
    ]
    if head:
        style += [('LINEBELOW', (0, 0), (-1, 0), 1.2, NAVY), ('BACKGROUND', (0, 0), (-1, 0), GREY)]
    t.setStyle(TableStyle(style))
    return t


NOTE = 'General guidance only, checked 13 December 2026 against the Finance Act 2083 and IRD notices for FY 2083/84. Check before acting.'
NOTE_CO = 'General guidance only, based on the Companies Act 2063 as checked on 13 December 2026. Check current OCR requirements before filing.'

# 1. TDS chart -------------------------------------------------------------
s = [Paragraph('TDS rate chart, FY 2083/84', h1),
     Paragraph('Tax deducted at source on payments made in Nepal, under sections 87 to 89 and 95A of the Income Tax Act 2058, '
               'as published by the Inland Revenue Department for 2083/84 (notice of 22 Shrawan 2083).', lede),
     Paragraph('Deposit the tax and file the e-TDS return within 25 days after the end of the month of payment.', cellb),
     Paragraph('Common payments by a resident business', h2),
     table([
         ['Payment', 'Section', 'Rate'],
         ['Salary', '87', 'Income tax bands (below)'],
         ['Service fee to a VAT-registered resident, or to a resident entity dealing in VAT-exempt supplies', '88(1)(4)', '1.5%'],
         ['Service fee, commission, royalty, sales bonus, retirement payment and similar (other cases)', '88(1)', '15%'],
         ['Contract or agreement payments above Rs 50,000', '89(1)', '1.5%'],
         ['Rent paid by a resident person (not house rent received by an individual)', '88(1)(5)', '10%'],
         ['Vehicle hire paid to a VAT-registered vehicle rental business', '88(1)(5ka)', '1.5%'],
         ['Transport service or hire of transport vehicles', '88(1)(8)', '2.5% (1.5% if VAT-registered)'],
         ['Interest with a source in Nepal (general)', '88(1)', '15%'],
         ['Interest to an individual from a bank, financial institution, cooperative or listed company, not business-related', '88(3)', '6% final'],
         ['Dividend', '88(2)', '5% final'],
         ['Meeting allowance, part-time teaching, setting or marking exam papers', '88(1)', '15% (final up to Rs 20,000 per meeting)'],
         ['Commission or service fee to an individual insurance agent (new)', '88(1)(14)', '20% final'],
         ['Payment by an e-commerce platform to its sellers', '95A', '1%'],
         ['Payment by a ride-sharing platform to an individual driver (new)', '95A', '1% final'],
         ['Mutual fund returns: individuals / others', '88(1)(6)', '5% / 15%'],
         ['Windfall gain (lottery, prize)', '88A(1)', '25% final'],
         ['Contract payment to a non-resident', '89(3)', '5%'],
     ], [104, 24, 46]),
     Paragraph('Capital gains collected at source', h2),
     table([
         ['Gain', 'Rate'],
         ['Listed shares, resident individual, held more than 365 days', '3.75% (from 22 Sep 2026)'],
         ['Listed shares, resident individual, held 365 days or less', '5% (from 22 Sep 2026)'],
         ['Listed shares, resident entity', '10%'],
         ['Unlisted shares: resident individual / resident entity', '10% / 15%'],
         ['Land or private building of an individual, held 5 years or more', '7.5%'],
         ['Land or private building of an individual, held under 5 years', '10%'],
         ['Land compulsorily acquired by the government', '2.5%'],
     ], [128, 46]),
     Paragraph('Salary: income tax bands for 2083/84 (single and married alike)', h2),
     table([
         ['Annual taxable income', 'Rate'],
         ['First Rs 10,00,000', '1% (not charged for SSF contributors, pension income or registered sole proprietorships)'],
         ['Next Rs 5,00,000 (to Rs 15 lakh)', '10%'],
         ['Next Rs 10,00,000 (to Rs 25 lakh)', '20%'],
         ['Next Rs 15,00,000 (to Rs 40 lakh)', '27%'],
         ['Above Rs 40,00,000', '29% (27% + 2 points)'],
     ], [70, 104]),
     Spacer(1, 6),
     Paragraph('No TDS is required on: house rent received by an individual; interest paid to a resident bank or financial institution; '
               'tax-exempt payments; payments by an individual not connected with their business. '
               'The capital gains rates on listed shares were cut by a Cabinet decision under section 18(1) of the Finance Act 2083.', small),
     ]
build('tds-rate-chart-2083-84.pdf', 'TDS rate chart 2083/84', NOTE, s)

# 2. Deadline checklist ---------------------------------------------------
box = '[  ]'
s = [Paragraph('Tax and compliance deadlines, FY 2083/84', h1),
     Paragraph('The fiscal year runs from 1 Shrawan 2083 to the end of Ashadh 2084. Tick each item as it is done.', lede),
     Paragraph('Every month', h2),
     table([
         ['Done', 'Deadline', 'What is due', 'Who'],
         [box, 'Within 25 days after the month', 'VAT return and payment (four-monthly filers: within 25 days after each four-month period)', 'VAT-registered businesses'],
         [box, 'Within 25 days after the month', 'Deposit TDS and file the e-TDS return', 'Anyone who withheld tax'],
         [box, 'Within 25 days after the month', 'Deposit salary TDS and the 1% social security tax where it applies', 'Employers'],
     ], [13, 38, 83, 40]),
     Paragraph('During the year', h2),
     table([
         ['Done', 'Deadline', 'What is due', 'Who'],
         [box, 'End of Poush 2083', 'Advance tax, first instalment: 40% of estimated tax for the year', 'Businesses and others with taxable income'],
         [box, 'End of Poush 2083', 'Turnover tax (D-02), first instalment', 'Small taxpayers on turnover tax'],
         [box, 'End of Poush 2083', 'Last day for the Finance Act 2083 amnesty schemes (unfiled returns, PAN, VAT dues)', 'Taxpayers with arrears'],
         [box, 'End of Poush 2083', 'Private companies: auditor-certified financial statements for 2082/83 to the OCR', 'Private limited companies'],
         [box, 'End of Chaitra 2083', 'Advance tax, second instalment: 70% in total', 'Businesses and others with taxable income'],
         [box, 'End of Ashadh 2084', 'Advance tax, third instalment: 100% in total; turnover tax second instalment', 'Businesses and others with taxable income'],
     ], [13, 34, 87, 40]),
     Paragraph('After the year ends (for the year ending Ashadh 2084)', h2),
     table([
         ['Done', 'Deadline', 'What is due', 'Who'],
         [box, 'End of Ashoj 2084', 'Annual income tax return and balance of tax (a 3-month extension can be requested online)', 'Everyone who must file'],
         [box, 'Within 6 months of year end', 'Public companies: annual general meeting', 'Public limited companies'],
         [box, 'Within 30 days of the AGM', 'Public companies: AGM return, financial statements and reports to the OCR', 'Public limited companies'],
         [box, 'End of Poush 2084', 'Private companies: auditor-certified financial statements to the OCR', 'Private limited companies'],
     ], [13, 34, 87, 40]),
     Spacer(1, 8),
     Paragraph('Sources: Income Tax Act 2058 (sections 90, 94, 96), VAT Act 2052, Finance Act 2083, Companies Act 2063 (sections 76, 80). '
               'If a deadline falls on a public holiday, check the tax office\'s notice for that year.', small),
     ]
build('tax-deadline-checklist-2083-84.pdf', 'Deadline checklist 2083/84', NOTE, s)

# 3. Company registration documents --------------------------------------
s = [Paragraph('Company registration: document checklist', h1),
     Paragraph('For a private limited company with Nepali shareholders, registered online with the Office of the Company Registrar (OCR). '
               'Foreign investment needs further approvals that are not listed here.', lede),
     Paragraph('Before you apply', h2),
     table([
         ['Done', 'Item', 'Notes'],
         [box, 'Proposed company name, with two or three alternatives', 'The name is reserved first; it must not match or closely resemble an existing name.'],
         [box, 'Objectives of the company', 'A clear list of the business the company will carry on. Some objectives need a licence from another body.'],
         [box, 'Registered office address', 'Province, district, municipality, ward and tole.'],
         [box, 'Authorized, issued and paid-up capital', 'The registration fee depends on authorized capital.'],
         [box, 'Shareholding of each shareholder', 'Number of shares and amount for each person or company.'],
     ], [13, 62, 99]),
     Paragraph('For each individual shareholder and director', h2),
     table([
         ['Done', 'Item', 'Notes'],
         [box, 'Citizenship certificate (clear scan, both sides)', 'Details must match exactly across all documents.'],
         [box, 'Recent passport-size photograph', ''],
         [box, 'Contact details: mobile number and email', ''],
         [box, 'Signature (and thumbprint where asked)', 'On the memorandum and articles and the application.'],
         [box, 'Directors: written consent to act as director', ''],
     ], [13, 62, 99]),
     Paragraph('For a company that is a shareholder', h2),
     table([
         ['Done', 'Item', 'Notes'],
         [box, 'Board resolution to invest and naming its representative', ''],
         [box, 'Its certificate of registration, memorandum and articles', ''],
         [box, 'Its latest share register or OCR record', ''],
     ], [13, 62, 99]),
     Paragraph('Documents we prepare with you', h2),
     table([
         ['Done', 'Item', 'Notes'],
         [box, 'Memorandum of association', 'Must agree with the online application and the articles.'],
         [box, 'Articles of association', 'Internal rules: board, meetings, share transfer.'],
         [box, 'Power of attorney, if someone files for the promoters', ''],
     ], [13, 62, 99]),
     Paragraph('After registration', h2),
     Paragraph('1. Download the certificate of incorporation (the PAN is issued with the registration).  '
               '2. Register at the local ward office and obtain any business licence the objectives need.  '
               '3. Open a bank account and deposit the share capital.  '
               '4. Register for VAT if required, and with the Social Security Fund once you employ staff.  '
               '5. Keep a calendar for monthly VAT and TDS returns and the annual OCR filing.', base),
     ]
build('company-registration-documents.pdf', 'Company registration checklist', NOTE_CO, s)

# 4. OCR annual filing steps ----------------------------------------------
s = [Paragraph('OCR annual filing steps for companies', h1),
     Paragraph('What a company does each year, after its financial year ends in Ashadh, to stay up to date with the Office of the Company Registrar.', lede),
     table([
         ['Step', 'What to do', 'When'],
         ['1', 'Close the books: bank reconciliations, stock count, fixed asset register, receivables and payables, accruals.', 'Shrawan'],
         ['2', 'Prepare the financial statements (balance sheet, income statement, cash flow statement, notes).', 'Shrawan to Bhadra'],
         ['3', 'Statutory audit by the company\'s auditor; agree any adjustments.', 'Bhadra to Ashoj'],
         ['4', 'File the income tax return with the audited figures (an extension of up to 3 months can be requested online).', 'By end of Ashoj'],
         ['5', 'Board meeting: approve the financial statements and directors\' report; call the AGM.', 'Kartik'],
         ['6', 'Annual general meeting (or shareholders\' decision where the articles allow): adopt the accounts, appoint the auditor, other business. Record the minutes.', 'Kartik to Mangsir'],
         ['7', 'Log in to the OCR online system and upload the required documents.', 'Private: by end of Poush. Public: within 30 days of the AGM'],
         ['8', 'Keep the acknowledgement, and update the company\'s registers and minute book.', 'After filing'],
     ], [12, 120, 42]),
     Paragraph('Documents to have ready for upload', h2),
     table([
         ['Done', 'Document', 'Private', 'Public'],
         [box, 'Annual financial statements certified by the auditor, with the auditor\'s report', 'Yes', 'Yes'],
         [box, 'Directors\' report', 'If asked', 'Yes'],
         [box, 'Number of shareholders present at the AGM and the decisions taken (AGM minutes)', 'Keep on file', 'Yes'],
         [box, 'Details of any change in directors, shareholders, capital or address during the year', 'If any', 'If any'],
     ], [13, 111, 25, 25]),
     Spacer(1, 6),
     Paragraph('Legal basis: Companies Act 2063, section 76 (AGM within six months of year end for public companies; rules apply to private companies), '
               'section 80(1) (public company return within 30 days of the AGM), section 80(2) (private company: auditor-certified financial statements '
               'within six months of year end), section 80(3) (electronic filing) and section 81 (fines for late filing, which grow with the delay and the '
               'company\'s paid-up capital).', small),
     Spacer(1, 4),
     Paragraph('Late by a year or more? File all missing years together and pay the accumulated fines. We can prepare overdue accounts and returns.', small),
     ]
build('ocr-annual-filing-steps.pdf', 'OCR annual filing steps', NOTE_CO, s)
print('ok')
