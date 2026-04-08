from pypdf import PdfReader
with open("P4-SPK-RPL.txt", "w", encoding="utf-8") as out:
    reader = PdfReader("P4-SPK-RPL.pdf")
    for page in reader.pages:
        out.write(page.extract_text() + "\n")
