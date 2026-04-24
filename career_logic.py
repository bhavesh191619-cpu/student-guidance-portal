import sys

student_class = sys.argv[1]
percentage = float(sys.argv[2])

if student_class == "10":
    if percentage >= 60:
        print("Eligible for Science stream")
    else:
        print("Commerce or Arts recommended")

elif student_class == "12":
    if percentage >= 70:
        print("Eligible for Engineering colleges")
    else:
        print("Alternative colleges recommended")
